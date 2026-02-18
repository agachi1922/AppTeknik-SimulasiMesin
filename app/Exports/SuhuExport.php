<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SuhuExport implements FromArray, WithHeadings
{
  protected $bulan, $tahun;

  public function __construct($bulan, $tahun)
  {
    $this->bulan = $bulan;
    $this->tahun = $tahun;
  }

  public function headings(): array
  {
    return array_merge(
      ['Mesin','Motor'],
      range(1, 31)
    );
  }

  public function array(): array
  {
    // isi dari matrix → flatten ke array excel
    // (aku bisa isiin full kalau kamu mau)
    return [];
  }
}
