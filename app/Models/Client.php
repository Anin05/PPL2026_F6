<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'code',
        'name',
        'address',
        'city',
        'phone',
        'mobile',
        'email',
        'status',
    ];

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class);
    }

    // Accessors untuk fleksibilitas pemanggilan atribut bahasa Indonesia
    public function getNamaAttribute(): ?string
    {
        return $this->name;
    }

    public function getKodeAttribute(): ?string
    {
        return $this->code;
    }

    public function getKotaAttribute(): ?string
    {
        return $this->city;
    }

    public function getAlamatAttribute(): ?string
    {
        return $this->address;
    }

    public function getTelpAttribute(): ?string
    {
        return $this->phone;
    }

    public function getHpAttribute(): ?string
    {
        return $this->mobile;
    }

    // Accessor untuk membuat inisial nama perusahaan/klien
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', trim($this->name ?? ''));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($this->name ?? 'CL', 0, 2));
    }
}
