<?php

namespace App\Exports;

use App\Models\Participant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ParticipantsExport implements FromCollection, WithHeadings
{
    protected $event;

    // Terima Event dari controller
    public function __construct($event)
    {
        $this->event = $event;
    }

    // Data peserta yang akan diexport
    public function collection()
    {
        return $this->event->participants()->select('name', 'email', 'phone')->get();
    }

    // Tambahkan heading kolom
    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Phone',
        ];
    }
}
