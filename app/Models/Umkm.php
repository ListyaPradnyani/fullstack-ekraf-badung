<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Umkm extends Model
{
    public const STATUSES = [
        'pending' => 'Menunggu kurasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = [
        'user_id', 'nama_pelaku', 'nama_brand', 'kecamatan', 'no_wa', 'alamat',
        'media_sosial', 'cerita_usaha', 'legalitas', 'produk', 'kesiapan', 'kategori',
        'jam_buka', 'setuju_data', 'tampilkan_kontak', 'status', 'catatan_admin', 'submitted_at', 'extra_answers',
    ];

    protected function casts(): array
    {
        return [
            'legalitas' => 'array',
            'kesiapan' => 'array',
            'setuju_data' => 'boolean',
            'tampilkan_kontak' => 'boolean',
            'submitted_at' => 'datetime',
            'extra_answers' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Umkm $u) {
            $u->files->each->delete();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(UmkmFile::class);
    }

    public function formSubmissions(): HasMany
    {
        return $this->hasMany(FormSubmission::class);
    }

    /**
     * Mengecek apakah brand UMKM pernah mengikuti event sebelumnya.
     */
    public function hasParticipatedInEvent(): bool
    {
        if ($this->relationLoaded('formSubmissions')) {
            return $this->formSubmissions->isNotEmpty();
        }

        return $this->formSubmissions()->exists();
    }

    /**
     * Mengecek apakah brand UMKM sudah mengikuti event dalam kurun waktu 1 tahun terakhir.
     */
    public function hasParticipatedWithinOneYear(): bool
    {
        $cutoff = now()->subYear();

        if ($this->relationLoaded('formSubmissions')) {
            return $this->formSubmissions->contains(
                fn (FormSubmission $s) => $s->submitted_at && $s->submitted_at->gte($cutoff)
            );
        }

        return $this->formSubmissions()
            ->where('submitted_at', '>=', $cutoff)
            ->exists();
    }

    /**
     * Daftar riwayat keikutsertaan event beserta nama event dan tahunnya.
     *
     * @return \Illuminate\Support\Collection<int, array{event: string, year: string, submitted_at: ?\Illuminate\Support\Carbon}>
     */
    public function eventParticipationHistory()
    {
        $submissions = $this->relationLoaded('formSubmissions')
            ? $this->formSubmissions->sortByDesc('submitted_at')
            : $this->formSubmissions()->with(['form.agenda', 'agenda'])->latest('submitted_at')->get();

        return $submissions->map(function (FormSubmission $s) {
            $eventName = $s->agenda?->nama
                ?? $s->form?->agenda?->nama
                ?? $s->form?->title
                ?? 'Event';

            return [
                'event' => $eventName,
                'year' => $s->submitted_at?->format('Y') ?? '-',
                'submitted_at' => $s->submitted_at,
            ];
        })->values();
    }

    public function scopeApproved(Builder $q): Builder
    {
        return $q->where('status', 'approved');
    }

    public function filesOf(string $jenis, ?string $label = null)
    {
        return $this->files->where('jenis', $jenis)
            ->when($label, fn ($c) => $c->where('label', $label))->values();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Daftar produk untuk chip di popup (dipisah baris baru / koma). */
    public function produkList(): array
    {
        $items = preg_split('/[\r\n,;]+/', (string) $this->produk) ?: [];

        return array_slice(array_values(array_filter(array_map('trim', $items), fn ($s) => $s !== '' && mb_strlen($s) <= 60)), 0, 6);
    }

    /** Nomor WA format internasional tanpa +. */
    public function waInternasional(): string
    {
        $d = preg_replace('/\D+/', '', (string) $this->no_wa);
        if ($d === '') {
            return '';
        }
        if (str_starts_with($d, '0')) {
            return '62'.substr($d, 1);
        }
        if (str_starts_with($d, '8')) {
            return '62'.$d;
        }

        return $d;
    }

    /** Tebak username Instagram dari isian media sosial (null bila tidak yakin). */
    public function instagramUsername(): ?string
    {
        $t = (string) $this->media_sosial;
        if (preg_match('~instagram\.com/([A-Za-z0-9._]+)~i', $t, $m)) {
            return $m[1];
        }
        if (preg_match('~\b(?:ig|instagram)\s*(?:[:.]\s*@?|\s@)([A-Za-z0-9._]{3,})~i', $t, $m)) {
            return $m[1];
        }
        if (! preg_match('~tiktok|tik tok|facebook|\bfb\b|shopee|tokopedia~i', $t) && preg_match('~@([A-Za-z0-9._]{3,})~', $t, $m)) {
            return $m[1];
        }

        return null;
    }

    public static function normalisasiKategori(?string $kategori, ?string $produk = null, ?string $namaBrand = null): string
    {
        $cat = trim((string) $kategori);
        if ($cat === '') {
            $keyword = strtolower(($produk ?? '') . ' ' . ($namaBrand ?? ''));
            if (preg_match('/(kopi|kuliner|jajan|makanan|minuman|kue|klepon|snack|catering|warung)/', $keyword)) {
                $cat = 'Kuliner';
            } elseif (preg_match('/(endek|batik|pakaian|kebaya|tas|sandal|kaos|songket|busana|aksesoris|collection|fashion|fesyen)/', $keyword)) {
                $cat = 'Fashion';
            } elseif (preg_match('/(foto|fotografi|kamera|studio foto)/', $keyword)) {
                $cat = 'Fotografi';
            } elseif (preg_match('/(game|gim|aplikasi|software)/', $keyword)) {
                $cat = 'Pengembang Permainan';
            } else {
                $cat = 'Kriya';
            }
        }

        $aliases = [
            'fesyen' => 'Fashion',
            'fashion' => 'Fashion',
            'aplikasi & game' => 'Pengembang Permainan',
            'gim' => 'Pengembang Permainan',
            'televisi dan radio' => 'TV & Radio',
            'dkv' => 'Desain Komunikasi Visual',
            'pasar seni' => 'Seni Rupa',
        ];

        return $aliases[mb_strtolower($cat)] ?? $cat;
    }

    /** Hitungan seluruh UMKM terdaftar per subsektor (key = nama subsektor huruf kecil). */
    public static function countsBySubsektor(): array
    {
        $counts = [];
        foreach (static::query()->get(['kategori', 'produk', 'nama_brand']) as $umkm) {
            $cat = mb_strtolower(static::normalisasiKategori($umkm->kategori, $umkm->produk, $umkm->nama_brand));
            $counts[$cat] = ($counts[$cat] ?? 0) + 1;
        }

        return $counts;
    }

    /** Bentuk data yang dibaca js/main.js di landing page. */
    public function toLanding(): array
    {
        $img = $this->filesOf('produk')->map->imageUrl()->filter()->first();
        $cat = static::normalisasiKategori($this->kategori, $this->produk, $this->nama_brand);

        return [
            'id' => $this->id,
            'name' => $this->nama_brand,
            'cat' => $cat,
            'loc' => $this->kecamatan ?: '',
            'img' => $img ?: '',
            'desc' => $this->cerita_usaha ?: $this->produk,
            'products' => $this->produkList(),
            'addr' => $this->alamat,
            'hours' => $this->jam_buka,
            'wa' => $this->tampilkan_kontak ? $this->waInternasional() : '',
            'ig' => $this->instagramUsername() ?: '',
        ];
    }
}
