<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SpreadsheetHelper
{
    /**
     * Baca seluruh baris worksheet secara aman.
     * Jika terdapat sel berisi teks kode/ekspresi berawalan '=' (misal '=>', '= $a > $b')
     * yang menyebabkan Calculation\Exception saat PhpSpreadsheet mengevaluasi rumus,
     * fallback otomatis membaca sel per sel sambil mempertahankan nilai mentah teksnya.
     */
    public static function readRowsSafe(Worksheet $sheet): array
    {
        try {
            return $sheet->toArray(null, true, true, false);
        } catch (\Throwable) {
            $highestRow    = $sheet->getHighestDataRow();
            $highestColStr = $sheet->getHighestDataColumn();
            $highestColIdx = Coordinate::columnIndexFromString($highestColStr);

            $rows = [];
            for ($r = 1; $r <= $highestRow; $r++) {
                $row = [];
                for ($c = 1; $c <= $highestColIdx; $c++) {
                    $coord = Coordinate::stringFromColumnIndex($c) . $r;
                    if (!$sheet->cellExists($coord)) {
                        $row[] = null;
                        continue;
                    }

                    $cell = $sheet->getCell($coord);

                    if ($cell->isFormula()) {
                        try {
                            $val = $cell->getCalculatedValue();
                        } catch (\Throwable) {
                            $old = $cell->getOldCalculatedValue();
                            $val = (!is_null($old) && $old !== '' && !str_starts_with((string) $old, '#'))
                                ? $old
                                : (string) $cell->getValue();
                        }
                        $row[] = $val;
                    } else {
                        $row[] = $cell->getFormattedValue();
                    }
                }
                $rows[] = $row;
            }

            return $rows;
        }
    }
}
