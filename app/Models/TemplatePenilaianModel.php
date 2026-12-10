<?php

namespace App\Models;

use CodeIgniter\Model;

class TemplatePenilaianModel extends Model
{
    protected $table            = 'template_penilaian';
    protected $primaryKey       = 'idTemplate';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'idAdmin',
        'jenisTemplate',
        'jenisPKM',
        'isiTemplate',
        'tahunBerlaku',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    protected $useTimestamps          = false;

    protected $validationRules = [
        'idAdmin'       => 'required|is_natural_no_zero',
        'jenisTemplate' => 'required|in_list[Administrasi,Substansi]',
        'jenisPKM'      => 'permit_empty|max_length[20]',
        'isiTemplate'   => 'required',
        'tahunBerlaku'  => 'required|exact_length[4]',
    ];

    /**
     * Ambil daftar aspek Administrasi aktif dari database (fallback ke default 29 aspek).
     *
     * @return array<int, array{no: int, aspek: string}>
     */
    public function getAdministrasiAspek(): array
    {
        $row = $this->where('jenisTemplate', 'Administrasi')
                    ->orderBy('tahunBerlaku', 'DESC')
                    ->orderBy('idTemplate', 'DESC')
                    ->first();

        if ($row && ! empty($row['isiTemplate'])) {
            $decoded = json_decode((string) $row['isiTemplate'], true);
            if (is_array($decoded) && ! empty($decoded)) {
                $out = [];
                $idx = 1;
                foreach ($decoded as $item) {
                    $aspek = trim((string) ($item['aspek'] ?? ''));
                    if ($aspek !== '') {
                        $out[] = [
                            'no'    => (int) ($item['no'] ?? $idx),
                            'aspek' => $aspek,
                        ];
                        $idx++;
                    }
                }
                if (! empty($out)) {
                    return $out;
                }
            }
        }

        $out = [];
        foreach (PeninjauanProposalModel::ASPEK_ADMINISTRASI_DEFAULT as $no => $aspek) {
            $out[] = ['no' => $no, 'aspek' => $aspek];
        }
        return $out;
    }

    /**
     * Ambil record template Administrasi mentah beserta daftar aspek.
     */
    public function getAdministrasiRecord(): ?array
    {
        return $this->where('jenisTemplate', 'Administrasi')
                    ->orderBy('tahunBerlaku', 'DESC')
                    ->orderBy('idTemplate', 'DESC')
                    ->first();
    }

    /**
     * Ambil rubrik Substansi dinamis untuk 1 jenis/skema PKM.
     * Format hasil: [['key' => '1', 'no' => '1', 'kriteria' => '...', 'bobot' => 15], ...]
     *
     * @return array<int, array{key: string, no: string, kriteria: string, bobot: int}>
     */
    public function getSubstansiRubrikByPkm(string $jenisPKM): array
    {
        $skema = strtoupper(trim($jenisPKM));
        $row   = $this->where('jenisTemplate', 'Substansi')
                      ->where('jenisPKM', $skema)
                      ->orderBy('tahunBerlaku', 'DESC')
                      ->orderBy('idTemplate', 'DESC')
                      ->first();

        if ($row && ! empty($row['isiTemplate'])) {
            $decoded = json_decode((string) $row['isiTemplate'], true);
            if (is_array($decoded) && ! empty($decoded)) {
                $out = [];
                foreach ($decoded as $i => $item) {
                    $no = (string) ($i + 1);
                    $out[] = [
                        'key'      => (string) ($item['key'] ?? $no),
                        'no'       => $no,
                        'kriteria' => trim((string) ($item['kriteria'] ?? '')),
                        'bobot'    => (int) ($item['bobot'] ?? 0),
                    ];
                }
                return $out;
            }
        }

        // Fallback jika skema baru belum memiliki template khusus -> coba PKM-RE
        if ($skema !== 'PKM-RE') {
            return $this->getSubstansiRubrikByPkm('PKM-RE');
        }

        return [];
    }

    /**
     * Ambil seluruh template Substansi per jenis PKM ter-indeks kode PKM.
     *
     * @return array<string, array>
     */
    public function getAllSubstansiMap(): array
    {
        $rows = $this->where('jenisTemplate', 'Substansi')
                     ->orderBy('jenisPKM', 'ASC')
                     ->findAll();

        $map = [];
        foreach ($rows as $row) {
            $skema = strtoupper(trim((string) $row['jenisPKM']));
            $items = json_decode((string) $row['isiTemplate'], true);
            $map[$skema] = [
                'idTemplate'   => (int) $row['idTemplate'],
                'jenisPKM'     => $skema,
                'tahunBerlaku' => $row['tahunBerlaku'],
                'items'        => is_array($items) ? $items : [],
            ];
        }

        return $map;
    }

    /**
     * Daftar skema/jenis PKM yang tersedia (gabungan konstanta 10 skema + tambahan dari template_penilaian).
     *
     * @return string[]
     */
    public function getAvailableJenisPkm(): array
    {
        $list = ProposalPkmModel::JENIS_PKM_LIST;
        $rows = $this->select('jenisPKM')
                     ->where('jenisTemplate', 'Substansi')
                     ->where('jenisPKM IS NOT NULL', null, false)
                     ->findAll();

        foreach ($rows as $r) {
            $k = strtoupper(trim((string) $r['jenisPKM']));
            if ($k !== '' && ! in_array($k, $list, true)) {
                $list[] = $k;
            }
        }

        return $list;
    }
}
