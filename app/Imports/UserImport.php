<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class UserImport implements WithMultipleSheets
{
    protected UserSheetImport $sheetImport;

    public function __construct(string $role)
    {
        $this->sheetImport = new UserSheetImport($role);
    }

    public function sheets(): array
    {
        // Only import the first sheet so reference sheets (e.g. "Daftar Kelas") are ignored.
        return [
            0 => $this->sheetImport,
        ];
    }

    public function getSuccessCount(): int
    {
        return $this->sheetImport->getSuccessCount();
    }

    public function getFailedRows(): array
    {
        return $this->sheetImport->getFailedRows();
    }
}

class UserSheetImport implements ToCollection
{
    protected string $role;
    protected array $kelasMap = [];
    protected int $successCount = 0;
    protected array $failedRows = [];

    public function __construct(string $role)
    {
        $this->role = $role;

        if ($this->role === 'siswa') {
            $activeClasses = Kelas::where('is_active', true)->get(['id', 'name', 'slug']);
            foreach ($activeClasses as $kelas) {
                $this->kelasMap[$this->normalize($kelas->name)] = $kelas->id;
                $this->kelasMap[$this->normalize($kelas->slug)] = $kelas->id;
            }
        }
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $excelRow = $index + 1;

            $no = isset($row[0]) ? trim((string) $row[0]) : '';
            $fullname = isset($row[1]) ? trim((string) $row[1]) : '';
            $rawUsername = isset($row[2]) ? trim((string) $row[2]) : '';
            $rawPassword = isset($row[3]) ? trim((string) $row[3]) : '';
            $rawKelas = isset($row[4]) ? trim((string) $row[4]) : '';

            // Skip completely empty rows
            if ($no === '' && $fullname === '' && $rawUsername === '' && $rawPassword === '' && $rawKelas === '') {
                continue;
            }

            // Skip header row (row 1)
            if ($index === 0) {
                continue;
            }

            // Validate fullname
            if ($fullname === '') {
                $this->failedRows[] = [
                    'row' => $excelRow,
                    'no' => $no,
                    'fullname' => $fullname,
                    'username' => $rawUsername,
                    'password' => $rawPassword,
                    'kelas' => $rawKelas,
                    'reason' => 'Nama lengkap kosong',
                ];
                continue;
            }

            // Resolve kelas for siswa
            $kelasId = null;
            if ($this->role === 'siswa') {
                if ($rawKelas === '') {
                    $this->failedRows[] = [
                        'row' => $excelRow,
                        'no' => $no,
                        'fullname' => $fullname,
                        'username' => $rawUsername,
                        'password' => $rawPassword,
                        'kelas' => $rawKelas,
                        'reason' => 'Kolom kelas kosong',
                    ];
                    continue;
                }

                $normalizedKelas = $this->normalize($rawKelas);
                if (!isset($this->kelasMap[$normalizedKelas])) {
                    $this->failedRows[] = [
                        'row' => $excelRow,
                        'no' => $no,
                        'fullname' => $fullname,
                        'username' => $rawUsername,
                        'password' => $rawPassword,
                        'kelas' => $rawKelas,
                        'reason' => "Kelas \"{$rawKelas}\" tidak ditemukan di data web",
                    ];
                    continue;
                }

                $kelasId = $this->kelasMap[$normalizedKelas];
            }

            $unencryptedPassword = $rawPassword !== '' ? $rawPassword : (string) rand(0, 99999999);
            $password = bcrypt($unencryptedPassword);

            $baseUsername = $rawUsername !== '' ? $rawUsername : (string) rand(0, 99999999);
            $username = $baseUsername;
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . Str::random(4);
            }

            User::create([
                'fullname' => $fullname,
                'username' => $username,
                'password' => $password,
                'unencrypted_password' => $unencryptedPassword,
                'role' => $this->role,
                'kelas_id' => $kelasId,
                'is_active' => true,
            ]);

            $this->successCount++;
        }
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }

    public function getFailedRows(): array
    {
        return $this->failedRows;
    }

    protected function normalize(string $value): string
    {
        $collapsed = preg_replace('/\s+/', ' ', trim($value));
        return mb_strtolower($collapsed ?? '');
    }
}
