<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Question extends Model {
    protected $fillable = [
        'exam_id', 'position', 'type', 'question_text',
        'image_path', 'options', 'option_images', 'answer_key', 'weight',
    ];

    protected function casts(): array {
        return [
            'options'       => 'array',
            'option_images' => 'array',
            'answer_key'    => 'array',
            'weight'        => 'decimal:2',
        ];
    }

    public function optionImageUrl(string $key): ?string
    {
        $path = $this->option_images[$key] ?? null;
        return $path ? Storage::url($path) : null;
    }

    public function exam() { return $this->belongsTo(Exam::class); }
}
