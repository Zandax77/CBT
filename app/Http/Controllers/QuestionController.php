<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    private function authorizeExam(Exam $exam): void
    {
        abort_unless(
            $exam->created_by == auth()->id() || auth()->user()->role === 'admin',
            403,
            'Anda tidak punya akses ke ujian ini.'
        );
    }

    /** Daftar soal ujian (mendukung filter jenis & pagination per halaman). */
    public function index(Request $request, Exam $exam)
    {
        $this->authorizeExam($exam);

        $typeFilter = $request->query('type');
        $query = $exam->questions()->orderBy('position');

        if ($typeFilter && in_array($typeFilter, ['PG','PG_MULTI','BENAR_SALAH','MENJODOHKAN'], true)) {
            $query->where('type', $typeFilter);
        }

        $perPageParam = $request->query('per_page', '20');
        if ($perPageParam === 'all') {
            $questions = $query->get();
        } else {
            $questions = $query->paginate((int) $perPageParam)->withQueryString();
        }

        $totalQuestions = $exam->questions()->count();
        $totalWeight    = $exam->questions()->sum('weight');
        $typeCounts     = $exam->questions()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type')->toArray();

        return view('questions.index', compact('exam', 'questions', 'totalQuestions', 'totalWeight', 'typeCounts', 'typeFilter', 'perPageParam'));
    }

    /**
     * Acak urutan soal menurut jenisnya.
     * Soal diacak per kelompok jenis (Pilihan Ganda, Benar/Salah, Menjodohkan),
     * dan nomor urut master (position) diperbarui dari 1..N.
     */
    public function shuffleByType(Exam $exam)
    {
        $this->authorizeExam($exam);

        $counts = [];

        DB::transaction(function () use ($exam, &$counts) {
            $questions = $exam->questions()->get();
            if ($questions->isEmpty()) {
                return;
            }

            // Standar urutan kelompok jenis
            $typeOrder = ['PG', 'PG_MULTI', 'BENAR_SALAH', 'MENJODOHKAN'];
            $grouped   = $questions->groupBy('type');

            $shuffled = collect();
            foreach ($typeOrder as $t) {
                if ($grouped->has($t)) {
                    $items = $grouped->get($t)->shuffle();
                    $counts[$t] = $items->count();
                    $shuffled = $shuffled->concat($items);
                }
            }
            foreach ($grouped as $type => $items) {
                if (!in_array($type, $typeOrder, true)) {
                    $itemsShuffled = $items->shuffle();
                    $counts[$type] = $itemsShuffled->count();
                    $shuffled = $shuffled->concat($itemsShuffled);
                }
            }

            // Offset sementara untuk mencegah pelanggaran unique(['exam_id', 'position'])
            $tempOffset = 1000000;
            foreach ($shuffled as $i => $q) {
                $q->update(['position' => $tempOffset + $i + 1]);
            }

            // Update ke urutan final 1 .. N
            foreach ($shuffled as $i => $q) {
                $q->update(['position' => $i + 1]);
            }
        });

        if (empty($counts)) {
            return redirect()->route('questions.list', $exam)
                ->with('warning', 'Tidak ada butir soal untuk diacak.');
        }

        $typeLabels = [
            'PG'          => 'Pilihan Ganda',
            'PG_MULTI'    => 'PG Kompleks',
            'BENAR_SALAH' => 'Benar/Salah',
            'MENJODOHKAN' => 'Menjodohkan',
        ];
        $summary = [];
        foreach ($counts as $t => $c) {
            $label = $typeLabels[$t] ?? $t;
            $summary[] = "$c $label";
        }
        $summaryText = implode(', ', $summary);

        return redirect()->route('questions.list', $exam)
            ->with('success', "Urutan soal berhasil diacak menurut jenisnya ($summaryText). Nomor urut soal telah diperbarui!");
    }

    /** Form tambah soal. */
    public function create(Exam $exam)
    {
        $this->authorizeExam($exam);
        return view('questions.form', ['exam' => $exam, 'question' => new Question()]);
    }

    /** Simpan soal baru. */
    public function store(Request $request, Exam $exam)
    {
        $this->authorizeExam($exam);

        $data = $this->validateQuestion($request);
        $data['exam_id']  = $exam->id;
        $data['position'] = $exam->questions()->max('position') + 1;

        if ($request->hasFile('image')) {
            Storage::disk('public')->makeDirectory('questions');
            $data['image_path'] = $request->file('image')->store('questions', 'public');
        }

        $optionImages          = $this->handleOptionImages($request, $data['type']);
        $data['option_images'] = !empty($optionImages) ? $optionImages : null;
        $data['options']       = $this->buildOptions($request, $data['type'], $optionImages);
        $data['answer_key']    = $this->buildAnswerKey($request, $data['type'], $data['options']);

        Question::create($data);

        return redirect()->route('questions.list', $exam)
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    /** Form edit soal. */
    public function edit(Exam $exam, Question $question)
    {
        $this->authorizeExam($exam);
        abort_unless($question->exam_id === $exam->id, 404);
        return view('questions.form', compact('exam', 'question'));
    }

    /** Update soal. */
    public function update(Request $request, Exam $exam, Question $question)
    {
        $this->authorizeExam($exam);
        abort_unless($question->exam_id === $exam->id, 404);

        $data = $this->validateQuestion($request);

        // Hapus gambar lama jika ada gambar baru
        if ($request->hasFile('image')) {
            Storage::disk('public')->makeDirectory('questions');
            if ($question->image_path) {
                Storage::disk('public')->delete($question->image_path);
            }
            $data['image_path'] = $request->file('image')->store('questions', 'public');
        }

        // Hapus gambar jika diminta
        if ($request->boolean('remove_image') && $question->image_path) {
            Storage::disk('public')->delete($question->image_path);
            $data['image_path'] = null;
        }

        $existingOptionImages  = is_array($question->option_images) ? $question->option_images : [];
        $optionImages          = $this->handleOptionImages($request, $data['type'], $existingOptionImages);
        $data['option_images'] = !empty($optionImages) ? $optionImages : null;
        $data['options']       = $this->buildOptions($request, $data['type'], $optionImages);
        $data['answer_key']    = $this->buildAnswerKey($request, $data['type'], $data['options']);

        $question->update($data);

        return redirect()->route('questions.list', $exam)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    /** Hapus soal. */
    public function destroy(Exam $exam, Question $question)
    {
        $this->authorizeExam($exam);
        abort_unless($question->exam_id === $exam->id, 404);

        if ($question->image_path) {
            Storage::disk('public')->delete($question->image_path);
        }

        if (is_array($question->option_images)) {
            foreach ($question->option_images as $optImgPath) {
                if ($optImgPath) {
                    Storage::disk('public')->delete($optImgPath);
                }
            }
        }

        $question->delete();

        return redirect()->route('questions.list', $exam)
            ->with('success', 'Soal berhasil dihapus.');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function validateQuestion(Request $r): array
    {
        $rules = [
            'type'          => 'required|in:PG,PG_MULTI,BENAR_SALAH,MENJODOHKAN',
            'question_text' => 'required|string|max:5000',
            'weight'        => 'required|numeric|min:0.1|max:100',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:3072',
            'remove_image'  => 'nullable|boolean',
            // Opsi PG / Benar-Salah
            'opt_a'         => 'nullable|string|max:500',
            'opt_b'         => 'nullable|string|max:500',
            'opt_c'         => 'nullable|string|max:500',
            'opt_d'         => 'nullable|string|max:500',
            'opt_e'         => 'nullable|string|max:500',
            // Allow multiple correct answers for PG
            'answer_pg'     => 'nullable|array',
            'answer_pg.*'   => 'in:A,B,C,D,E',
            'answer_bs'     => 'nullable|in:A,B',
            // Menjodohkan
            'premise.*'     => 'nullable|string|max:300',
            'pair.*'        => 'nullable|string|max:300',
            'match_key'     => 'nullable|string|max:200',
        ];

        foreach (['a', 'b', 'c', 'd', 'e'] as $suffix) {
            $rules["opt_image_{$suffix}"]        = 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048';
            $rules["remove_opt_image_{$suffix}"] = 'nullable|boolean';
        }

        return $r->validate($rules);
    }

    /**
     * Upload, pertahankan, atau hapus gambar pada opsi jawaban PG / PG_MULTI.
     */
    private function handleOptionImages(Request $r, string $type, array $existing = []): array
    {
        if (!in_array($type, ['PG', 'PG_MULTI'], true)) {
            foreach ($existing as $path) {
                if ($path) {
                    Storage::disk('public')->delete($path);
                }
            }
            return [];
        }

        $result = [];
        $map = ['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd', 'E' => 'e'];

        foreach ($map as $key => $suffix) {
            $fileField   = "opt_image_{$suffix}";
            $removeField = "remove_opt_image_{$suffix}";
            $currentPath = $existing[$key] ?? null;

            if ($r->hasFile($fileField) && $r->file($fileField)->isValid()) {
                Storage::disk('public')->makeDirectory('questions/options');
                if ($currentPath) {
                    Storage::disk('public')->delete($currentPath);
                }
                $result[$key] = $r->file($fileField)->store('questions/options', 'public');
            } elseif ($r->boolean($removeField)) {
                if ($currentPath) {
                    Storage::disk('public')->delete($currentPath);
                }
            } elseif ($currentPath) {
                $result[$key] = $currentPath;
            }
        }

        return $result;
    }

    private function buildOptions(Request $r, string $type, array $optionImages = []): array
    {
        if ($type === 'PG' || $type === 'PG_MULTI') {
            $opts = [];
            foreach (['A' => 'opt_a', 'B' => 'opt_b', 'C' => 'opt_c', 'D' => 'opt_d', 'E' => 'opt_e'] as $k => $f) {
                $val = trim((string) $r->input($f, ''));
                if ($val !== '' || !empty($optionImages[$k])) {
                    $opts[$k] = $val;
                }
            }
            return $opts;
        }

        if ($type === 'BENAR_SALAH') {
            return ['A' => 'Benar', 'B' => 'Salah'];
        }

        // MENJODOHKAN
        $opts = [];
        $keys = ['A', 'B', 'C', 'D', 'E'];
        foreach ($r->input('premise', []) as $i => $text) {
            $text = trim($text);
            if ($text !== '' && isset($keys[$i])) {
                $opts[$keys[$i]] = $text;
            }
        }
        $pairs = array_values(array_filter(array_map('trim', $r->input('pair', [])), fn($x) => $x !== ''));
        if (!empty($pairs)) {
            $opts['__pairs'] = $pairs;
        }
        return $opts;
    }

    private function buildAnswerKey(Request $r, string $type, array $options): string
    {
        if ($type === 'PG' || $type === 'PG_MULTI') {
            // Support multiple correct answers, return comma-separated values
            $answers = $r->input('answer_pg', []);
            if (!is_array($answers)) {
                $answers = [$answers];
            }
            $answers = array_map('strtoupper', $answers);
            return implode(',', $answers);
        }
        if ($type === 'BENAR_SALAH') {
            return strtoupper($r->input('answer_bs', 'A'));
        }
        return trim($r->input('match_key', ''));
    }
}
