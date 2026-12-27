<?php

namespace App\Models;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $table = 'docentes';
    protected $primaryKey = 'id_docente';
    public $timestamps = false;

    protected $fillable = [
        'dni',
        'nombres',
        'apellidos',
        'genero',
        'cargo',
        'especialidad',
        'horario_entrada',
        'horario_salida',
        'fecha_ingreso_laboral',
        'direccion',
        'telefono',
        'estado',
        'codigo_qr',
        'foto',
        'id_distrito',
        'fecha_registro',
    ];

    protected $casts = [
        'fecha_registro' => 'datetime',
        'fecha_ingreso_laboral' => 'date',
    ];

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'id_docente', 'id_docente');
    }

    public function distrito()
    {
        return $this->belongsTo(Distrito::class, 'id_distrito', 'id_distrito');
    }

    public function resumenes()
    {
        return $this->hasMany(ResumenDocente::class, 'id_docente', 'id_docente');
    }

    public function getCargoFormateadoAttribute(): string
    {
        return ucfirst($this->cargo);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombres} {$this->apellidos}");
    }

    public function getInicialesAttribute(): string
    {
        $first = mb_substr($this->nombres ?? '', 0, 1);
        $last = mb_substr($this->apellidos ?? '', 0, 1);

        return mb_strtoupper($first . $last) ?: 'ID';
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto) {
            return null;
        }

        return str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')
            ? $this->foto
            : null;
    }

    /**
     * Generates the QR code dynamically in memory as a Base64 data URI.
     * Avoids disk writes and storage symlinks on read-only serverless filesystems.
     */
    public function getCodigoQrBase64Attribute(): string
    {
        $payload = (string) ($this->codigo_qr ?: $this->dni);
        if ($payload === '') {
            return '';
        }

        $qrCode = QrCode::create($payload)
            ->setSize(220)
            ->setMargin(8);

        $writer = extension_loaded('gd') ? new PngWriter() : new SvgWriter();

        return $writer->write($qrCode)->getDataUri();
    }
}
