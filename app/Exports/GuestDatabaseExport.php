<?php
namespace App\Exports;

use App\Models\BookingGuestId;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Illuminate\Support\Facades\Auth;
use DB;

class GuestDatabaseExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting
{
    protected $search_name;
    protected $property_name;
    protected $search_email;
    protected $search_mobile;

    public function __construct(array $data)
    {
        $this->search_name    = $data['search_name'] ?? null;
        $this->property_name  = $data['property_name'] ?? null;
        $this->search_email   = $data['search_email'] ?? null;
        $this->search_mobile  = $data['search_mobile'] ?? null;
    }

    public function collection()
    {
        DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

        $user = Auth::guard('admin')->user();

        $query = BookingGuestId::with([
            'propertyBooking' => function ($q) {
                $q->whereNull('deleted_at');
            },
            'propertyBooking.homeUnit.locationData',
            //'propertyBooking.homeMultiUnit.locationData'
        ]);

        // 🔹 Name Filter
        if ($this->search_name) {
            $query->where('name', 'like', '%' . $this->search_name . '%');
        }

        // 🔹 Email Filter
        if ($this->search_email) {
            $query->where('email', 'like', '%' . $this->search_email . '%');
        }

        // 🔹 Mobile Filter
        if ($this->search_mobile) {
            $query->where('mobile_no', 'like', '%' . $this->search_mobile . '%');
        }

        // 🔹 Property Name Filter (unit & multiunit)
        if ($this->property_name) {
            $query->where(function ($q) {
                $q->whereHas('propertyBooking.homeUnit', function ($q2) {
                    $q2->where('unit_name', 'like', '%' . $this->property_name . '%');
                })
                ->orWhereHas('propertyBooking.homeMultiUnit', function ($q2) {
                    $q2->where('unit_name', 'like', '%' . $this->property_name . '%');
                });
            });
        }

        // 🔹 Role Based Filter
        if ($user->role_id != 1) {
            $query->where('user_id', $user->id);
        }

        return $query
            ->whereHas('propertyBooking', function ($q) {
                $q->whereNull('deleted_at');
            })
            ->groupBy('mobile_no')
            ->orderBy('id', 'ASC')
            ->get();
    }

    public function map($guest): array
    {
        // Property Name & Location Handle
        $propertyName = '';
        $locationName = '';

        if ($guest->propertyBooking) {
            if ($guest->propertyBooking->pType === 'unit') {
                $propertyName = $guest->propertyBooking->homeUnit->unit_name ?? '';
                $locationName = $guest->propertyBooking->homeUnit->locationData->location_name ?? '';
            } elseif ($guest->propertyBooking->pType === 'multiunit') {
                $propertyName = $guest->propertyBooking->homeMultiUnit->unit_name ?? '';
                $locationName = $guest->propertyBooking->homeMultiUnit->locationData->location_name ?? '';
            }
        }

        return [
            $guest->name ?? '',
            $propertyName,
            $locationName,
            $guest->email ?? '',
            !empty($guest->mobile_no)
                ? (!empty($guest->country_code)
                    ? '+' . $guest->country_code . ' ' . $guest->mobile_no
                    : $guest->mobile_no)
                : '',
        ];
    }

    public function headings(): array
    {
        return [
            'NAME',
            'PROPERTY NAME',
            'LOCATION',
            'EMAIL',
            'PHONE NUMBER',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
            'B' => NumberFormat::FORMAT_TEXT,
            'C' => NumberFormat::FORMAT_TEXT,
            'D' => NumberFormat::FORMAT_TEXT,
            'E' => NumberFormat::FORMAT_TEXT,
        ];
    }
}
