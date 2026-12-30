<?php

namespace App\Exports;

use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class UserTemplateExport implements WithMultipleSheets
{
    protected string $role;
    protected array $rows;
    protected bool $isFailedExport;

    public function __construct(string $role = 'siswa', array $rows = [], bool $isFailedExport = false)
    {
        $this->role = $role;
        $this->rows = $rows;
        $this->isFailedExport = $isFailedExport;
    }

    public function sheets(): array
    {
        if ($this->role === 'siswa') {
            $kelasList = Kelas::where('is_active', true)
                ->orderBy('name', 'asc')
                ->pluck('name')
                ->values()
                ->all();

            return [
                new UserTemplateDataSheet($this->role, $this->rows, $kelasList, $this->isFailedExport),
                new KelasReferenceSheet($kelasList),
            ];
        }

        return [
            new UserTemplateDataSheet($this->role, $this->rows, [], $this->isFailedExport),
        ];
    }
}

class UserTemplateDataSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    protected string $role;
    protected array $rows;
    protected array $kelasList;
    protected bool $isFailedExport;

    public function __construct(string $role, array $rows, array $kelasList, bool $isFailedExport)
    {
        $this->role = $role;
        $this->rows = $rows;
        $this->kelasList = $kelasList;
        $this->isFailedExport = $isFailedExport;
    }

    public function title(): string
    {
        return 'Data ' . ucfirst($this->role);
    }

    public function array(): array
    {
        $isSiswa = $this->role === 'siswa';

        $headers = [
            'No',
            'Nama Lengkap',
            'Username (Opsional)',
            'Password (Opsional)',
        ];

        if ($isSiswa) {
            $headers[] = 'Kelas';
        }

        $data = [$headers];

        if ($this->isFailedExport && !empty($this->rows)) {
            foreach ($this->rows as $index => $row) {
                $line = [
                    $row['no'] !== '' && $row['no'] !== null ? $row['no'] : ($index + 1),
                    $row['fullname'] ?? '',
                    $row['username'] ?? '',
                    $row['password'] ?? '',
                ];
                if ($isSiswa) {
                    $line[] = $row['kelas'] ?? '';
                }
                $data[] = $line;
            }
        } elseif (!$this->isFailedExport) {
            $example = [
                1,
                'John Doe',
                'JHN123',
                'DOE123',
            ];
            if ($isSiswa) {
                $example[] = $this->kelasList[0] ?? '';
            }
            $data[] = $example;
        }

        return $data;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $isSiswa = $this->role === 'siswa';
                $lastCol = $isSiswa ? 'E' : 'D';

                // Style header row
                $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4E73DF'],
                    ],
                ]);
                $sheet->freezePane('A2');

                if ($isSiswa && !empty($this->kelasList)) {
                    $lastKelasRow = count($this->kelasList) + 1;
                    $formula = "'Daftar Kelas'!\$A\$2:\$A\${$lastKelasRow}";

                    $maxValidationRow = max(2000, count($this->rows) + 50);

                    $validation = $sheet->getCell('E2')->getDataValidation();
                    $validation->setType(DataValidation::TYPE_LIST);
                    $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
                    $validation->setAllowBlank(true);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setShowDropDown(true);
                    $validation->setPromptTitle('Pilih Kelas');
                    $validation->setPrompt('Pilih kelas dari dropdown agar sesuai dengan data di web.');
                    $validation->setErrorTitle('Kelas Tidak Sesuai');
                    $validation->setError('Nama kelas harus sesuai dengan daftar pada sheet "Daftar Kelas".');
                    $validation->setFormula1($formula);

                    for ($row = 3; $row <= $maxValidationRow; $row++) {
                        $sheet->getCell("E{$row}")->setDataValidation(clone $validation);
                    }
                }
            },
        ];
    }
}

class KelasReferenceSheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    protected array $kelasList;

    public function __construct(array $kelasList)
    {
        $this->kelasList = $kelasList;
    }

    public function title(): string
    {
        return 'Daftar Kelas';
    }

    public function array(): array
    {
        $rows = [['Daftar Kelas Aktif (Referensi Web — Jangan Diubah)']];

        foreach ($this->kelasList as $name) {
            $rows[] = [$name];
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '858796'],
                    ],
                ]);
                $sheet->getTabColor()->setRGB('858796');
                $sheet->freezePane('A2');

                // Read-only protection without locking password so users can still view/copy
                $sheet->getProtection()->setSheet(true);
                $sheet->getProtection()->setSelectLockedCells(true);
                $sheet->getProtection()->setSelectUnlockedCells(true);
            },
        ];
    }
}
