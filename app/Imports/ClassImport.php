<?php

namespace App\Imports;

use App\Models\Kelas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ClassImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            // Skip header row (row 1)
            if ($index === 0) {
                continue;
            }

            $name = isset($row[1]) ? trim((string) $row[1]) : '';
            if ($name === '') {
                continue;
            }

            $parts = explode(' ', $name, 2);
            $firstPart = $parts[0];
            $remainingPart = $parts[1] ?? '';

            if (is_numeric($firstPart)) {
                $romanNumeral = $this->toRoman($firstPart);
                $toLower = strtolower($romanNumeral . ' ' . $remainingPart);
            } else {
                $toLower = strtolower($name);
            }

            $slug = str_replace(' ', '-', $toLower);

            Kelas::create([
                'name' => $name,
                'slug' => $slug,
                'is_active' => true,
            ]);
        }
    }

    public function toRoman($num)
    {
        $n = intval($num);
        $result = '';
        $lookup = ['M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1];
        foreach ($lookup as $roman => $value) {
            $matches = intval($n / $value);
            $result .= str_repeat($roman, $matches);
            $n = $n % $value;
        }
        return $result;
    }
}
