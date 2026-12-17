<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'slug',
        'jenis',
        'deskripsi',
        'info_jadwal',
        'status_buka',
        'periode_buka',
        'periode_tutup',
        'survei_wajib',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'status_buka' => 'boolean',
            'survei_wajib' => 'boolean',
            'periode_buka' => 'date',
            'periode_tutup' => 'date',
            'urutan' => 'integer',
        ];
    }

    public function isOpen(): bool
    {
        if (! $this->status_buka) {
            return false;
        }

        $today = now()->startOfDay();

        if ($this->periode_buka && $today->lt($this->periode_buka->copy()->startOfDay())) {
            return false;
        }

        if ($this->periode_tutup && $today->gt($this->periode_tutup->copy()->endOfDay())) {
            return false;
        }

        return true;
    }

    public function getStatusMessage(): ?string
    {
        if (! $this->status_buka) {
            return "Pendaftaran untuk program '{$this->nama}' sedang ditutup oleh pengelola.";
        }

        $today = now()->startOfDay();

        if ($this->periode_buka && $today->lt($this->periode_buka->copy()->startOfDay())) {
            return "Pendaftaran untuk program '{$this->nama}' belum dibuka (jadwal buka: " . $this->periode_buka->format('d/m/Y') . ").";
        }

        if ($this->periode_tutup && $today->gt($this->periode_tutup->copy()->endOfDay())) {
            return "Pendaftaran untuk program '{$this->nama}' telah berakhir pada tanggal " . $this->periode_tutup->format('d/m/Y') . ".";
        }

        return null;
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(ProgramRequirement::class)->orderBy('urutan');
    }

    public function formFields(): HasMany
    {
        return $this->hasMany(FormField::class)->orderBy('urutan');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function counters(): HasMany
    {
        return $this->hasMany(ApplicationCounter::class);
    }

    public function getFotoUrlAttribute(): string
    {
        $customPath = 'images/programs/' . $this->slug . '.jpg';
        if (file_exists(public_path($customPath))) {
            return asset($customPath);
        }
        return asset('images/hero_gsc.jpg');
    }

    public function getKategoriLabelAttribute(): string
    {
        return match ($this->kode) {
            'BNR' => 'Papan & Sanitasi Layak',
            'AMB' => 'Kesehatan & Gawat Darurat',
            'RSG' => 'Akomodasi & Pendampingan Pasien',
            'BAA' => 'Pendidikan & Beasiswa',
            'RSH' => 'Pembinaan Rohani & Dakwah',
            default => ($this->jenis === 'bantuan' ? 'Program Bantuan Sosial' : 'Program Dakwah & Pemberdayaan'),
        };
    }

    public function getDetailInformasiAttribute(): array
    {
        $details = [
            'BNR' => [
                'tujuan' => 'Mewujudkan hunian yang aman, sehat, dan bermartabat bagi keluarga dhuafa di Kabupaten Cilacap yang tinggal di rumah tidak layak huni (RTLH).',
                'sasaran' => 'Keluarga mustahik berpenghasilan rendah yang memiliki tanah/hunian sendiri atau berstatus legal jelas di wilayah Kabupaten Cilacap, dengan kondisi rumah membahayakan keselamatan atau tidak memenuhi standar kesehatan.',
                'manfaat' => 'Bantuan material bangunan, dukungan tenaga perbaikan fisik (atap, dinding, sanitasi dasar, dan lantai), serta pendampingan gotong royong warga hingga rumah layak dihuni.',
                'tahapan' => [
                    'Pendaftaran permohonan melalui portal online dengan melampirkan berkas KTP, KK, dan foto kondisi rumah.',
                    'Pemeriksaan kelengkapan dan keabsahan berkas administratif oleh staf verifikator LAZ GSC.',
                    'Survei kelayakan fisik langsung ke lokasi rumah pemohon oleh Tim Program GSC.',
                    'Rapat komite pertimbangan dan persetujuan alokasi bantuan oleh Manajer Program.',
                    'Pelaksanaan renovasi gotong royong dan serah terima kunci rumah layak huni.',
                ],
                'catatan_khusus' => 'Program ini mewajibkan survei verifikasi faktual ke lokasi rumah pemohon sebelum keputusan bantuan diterbitkan.',
            ],
            'AMB' => [
                'tujuan' => 'Memberikan layanan transportasi medis darurat dan rujukan yang cepat, ramah, dan bebas biaya bagi mustahik serta masyarakat dhuafa yang membutuhkan pertolongan.',
                'sasaran' => 'Pasien dhuafa yang membutuhkan antar-jemput berobat rawat jalan berkala, pasien rujukan antar fasilitas kesehatan, keadaan darurat medis, atau pengantaran jenazah ke tempat peristirahatan.',
                'manfaat' => 'Fasilitas armada ambulans berpendingin udara lengkap dengan brankar pasien, tabung oksigen pendukung, driver siaga, dan pendampingan petugas piket.',
                'tahapan' => [
                    'Pengisian formulir permohonan atau kontak koordinasi dengan menyertakan KTP pemohon dan surat rujukan/keterangan medis.',
                    'Verifikasi ketersediaan armada dan penentuan jadwal penjemputan oleh tim piket ambulans.',
                    'Petugas armada menjemput pasien di titik lokasi sesuai jadwal yang disepakati.',
                    'Pengantaran pasien ke rumah sakit atau pemakaman dengan pendampingan penuh.',
                ],
                'catatan_khusus' => 'Layanan diprioritaskan bagi kasus darurat dan pasien rujukan dhuafa dengan koordinasi petugas piket siaga.',
            ],
            'RSG' => [
                'tujuan' => 'Menyediakan fasilitas tempat tinggal sementara yang bersih, nyaman, dan bermartabat bagi pasien dhuafa luar kota serta pendampingnya selama menjalani pengobatan berulang.',
                'sasaran' => 'Pasien prasejahtera beserta keluarga pendamping dari daerah pelosok/luar kota yang sedang menjalani terapi rutin (kemoterapi, radioterapi, hemodialisa, atau kontrol bedah) di rumah sakit rujukan di Cilacap.',
                'manfaat' => 'Tempat tidur yang nyaman, ruang istirahat keluarga, fasilitas dapur bersama, air bersih, bimbingan doa dan rohani, serta pendampingan sosial dari relawan GSC.',
                'tahapan' => [
                    'Pengajuan formulir Rumah Singgah dengan mengunggah KTP dan surat rujukan dari rumah sakit.',
                    'Verifikasi berkas administratif dan konfirmasi ketersediaan kamar oleh pengelola.',
                    'Penerimaan tamu di Rumah Singgah GSC dan penjelasan tata tertib hunian.',
                    'Pendampingan selama masa berobat hingga pasien diperkenankan pulang oleh tim medis.',
                ],
                'catatan_khusus' => 'Penempatan kamar disesuaikan dengan ketersediaan kapasitas dan memprioritaskan pasien dengan jadwal tindakan medis aktif.',
            ],
            'BAA' => [
                'tujuan' => 'Mencegah anak yatim dan dhuafa putus sekolah serta membuka akses pendidikan yang merata untuk membangun masa depan generasi penerus bangsa yang berakhlak mulia.',
                'sasaran' => 'Siswa jenjang SD, SMP, SMA/sederajat dari keluarga mustahik berpenghasilan rendah atau berstatus yatim/piatu di Kabupaten Cilacap yang terancam putus sekolah karena tunggakan biaya pendidikan.',
                'manfaat' => 'Penyelesaian tunggakan biaya sekolah/SPP, subsidi peralatan sekolah dan seragam, serta pendampingan motivasi belajar secara berkala.',
                'tahapan' => [
                    'Pengisian permohonan beasiswa dengan melampirkan KTP orang tua/wali, Kartu Keluarga, rapor terakhir, dan surat keterangan tunggakan dari sekolah.',
                    'Pemeriksaan berkas dan konfirmasi keabsahan data ke pihak sekolah oleh tim verifikasi.',
                    'Survei kelayakan kondisi ekonomi keluarga oleh tim lapangan GSC.',
                    'Persetujuan bantuan oleh Manajer Program dan penyaluran langsung ke rekening resmi lembaga sekolah atau pemohon.',
                ],
                'catatan_khusus' => 'Bantuan disalurkan secara terarah langsung berkoordinasi dengan pihak sekolah terkait rincian pembiayaan.',
            ],
            'RSH' => [
                'tujuan' => 'Menguatkan nilai-nilai keislaman, kemampuan literasi Al-Qur\'an, pembinaan akhlak, serta pelatihan keterampilan hidup bagi jamaah dan warga binaan GSC.',
                'sasaran' => 'Masyarakat umum, pemuda, ibu rumah tangga, dan mustahik binaan di sekitar balai binaan LAZ GSC Cilacap.',
                'manfaat' => 'Program tahsin Al-Qur\'an intensif, kajian tematik pekanan, modul belajar gratis, serta pelatihan keterampilan wirausaha sosial praktis.',
                'tahapan' => [
                    'Pendaftaran peserta secara mandiri melalui formulir online.',
                    'Konfirmasi kelompok belajar dan pemilihan jadwal kegiatan yang diminati.',
                    'Mengikuti sesi orientasi dan pembelajaran berkala di balai binaan GSC.',
                ],
                'catatan_khusus' => 'Kegiatan diselenggarakan tanpa pungutan biaya, terbuka bagi jamaah yang berkomitmen mengikuti jadwal pembinaan.',
            ],
        ];

        return $details[$this->kode] ?? [
            'tujuan' => $this->deskripsi,
            'sasaran' => 'Masyarakat yang memenuhi kriteria mustahik zakat dan membutuhkan bantuan di wilayah operasional LAZ GSC.',
            'manfaat' => 'Penyaluran bantuan sosial terpadu sesuai ketentuan program dan ketersediaan alokasi dana donasi.',
            'tahapan' => [
                'Pengisian formulir pendaftaran secara online.',
                'Verifikasi dokumen oleh tim LAZ GSC.',
                'Penilaian kelayakan dan persetujuan bantuan.',
                'Penyaluran dan dokumentasi manfaat program.',
            ],
            'catatan_khusus' => 'Proses verifikasi dilakukan secara teliti untuk menjaga amanah dana umat.',
        ];
    }
}
