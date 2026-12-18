<?php

namespace App\Services;

use App\Models\CashTransaction;
use App\Models\Complaint;
use App\Models\Dues;
use App\Models\DuesType;
use App\Models\Family;
use App\Models\LetterRequest;
use App\Models\LocalAttraction;
use App\Models\LocalProduct;
use App\Models\Neighborhood;
use App\Models\NeighborhoodCashTransaction;
use App\Models\PortalPost;
use App\Models\Resident;
use App\Models\User;
use App\Models\VillageOfficial;
use Illuminate\Database\Eloquent\Builder;

class GlobalSearchService
{
    public function search(array $filters): array
    {
        $term = trim($filters['q'] ?? '');
        $selectedModule = $filters['module'] ?? 'all';
        $category = trim($filters['category'] ?? '');
        $definitions = $this->definitions();
        $results = [];

        foreach ($definitions as $key => $definition) {
            if ($selectedModule !== 'all' && $selectedModule !== $key) {
                continue;
            }

            $query = $definition['model'] === User::class
                ? User::forCurrentTenant()
                : $definition['model']::query();
            if ($term !== '') {
                $query->where(function (Builder $builder) use ($definition, $term): void {
                    foreach ($definition['fields'] as $field) {
                        $builder->orWhere($field, 'like', '%'.$term.'%');
                    }
                    if (isset($definition['relatedSearch'])) {
                        $definition['relatedSearch']($builder, $term);
                    }
                });
            }
            if ($category !== '' && isset($definition['category'])) {
                $query->where($definition['category'], $category);
            }
            if ($filters['from'] ?? null) {
                $query->whereDate($definition['date'], '>=', $filters['from']);
            }
            if ($filters['to'] ?? null) {
                $query->whereDate($definition['date'], '<=', $filters['to']);
            }

            foreach ($query->orderByDesc($definition['date'])->limit(10)->get() as $record) {
                $results[] = [
                    'module' => $definition['label'],
                    'category' => isset($definition['category']) ? $record->{$definition['category']} : null,
                    'title' => $definition['title']($record),
                    'detail' => $definition['detail']($record),
                    'date' => $record->{$definition['date']}?->format('Y-m-d'),
                    'url' => $definition['url']($record),
                ];
            }
        }

        usort($results, fn (array $a, array $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));

        return array_slice($results, 0, 100);
    }

    public function modules(): array
    {
        return collect($this->definitions())
            ->mapWithKeys(fn (array $definition, string $key) => [$key => $definition['label']])
            ->all();
    }

    private function definitions(): array
    {
        return [
            'residents' => [
                'label' => 'Penduduk',
                'model' => Resident::class,
                'fields' => ['name', 'nik'],
                'category' => 'status',
                'date' => 'created_at',
                'title' => fn (Resident $resident) => $resident->name,
                'detail' => fn (Resident $resident) => 'Status: '.$resident->status,
                'url' => fn (Resident $resident) => route('admin.residents.show', $resident),
                'relatedSearch' => fn (Builder $query, string $term) => $query->orWhereHas('family', fn (Builder $family) => $family->where('kk_number', 'like', '%'.$term.'%')),
            ],
            'families' => [
                'label' => 'Kartu keluarga',
                'model' => Family::class,
                'fields' => ['kk_number'],
                'category' => null,
                'date' => 'created_at',
                'title' => fn (Family $family) => 'KK '.$family->kk_number,
                'detail' => fn (Family $family) => $family->residents()->count().' anggota keluarga',
                'url' => fn () => route('admin.residents.index'),
            ],
            'users' => [
                'label' => 'Akun',
                'model' => User::class,
                'fields' => ['name', 'email', 'nik'],
                'category' => 'role',
                'date' => 'created_at',
                'title' => fn (User $user) => $user->name,
                'detail' => fn (User $user) => 'Akun '.ucfirst($user->role),
                'url' => fn (User $user) => route('admin.citizens.edit', $user),
            ],
            'letters' => [
                'label' => 'Pengajuan surat',
                'model' => LetterRequest::class,
                'fields' => ['letter_type', 'purpose', 'status'],
                'category' => 'letter_type',
                'date' => 'created_at',
                'title' => fn (LetterRequest $letter) => $letter->letter_type,
                'detail' => fn (LetterRequest $letter) => 'Status: '.$letter->status,
                'url' => fn () => route('admin.letters.index'),
            ],
            'complaints' => [
                'label' => 'Aspirasi',
                'model' => Complaint::class,
                'fields' => ['title', 'description', 'category', 'status'],
                'category' => 'category',
                'date' => 'created_at',
                'title' => fn (Complaint $complaint) => $complaint->title,
                'detail' => fn (Complaint $complaint) => 'Status: '.$complaint->status,
                'url' => fn () => route('admin.complaints.index'),
            ],
            'posts' => [
                'label' => 'Berita dan pengumuman',
                'model' => PortalPost::class,
                'fields' => ['title', 'excerpt', 'body', 'category'],
                'category' => 'category',
                'date' => 'created_at',
                'title' => fn (PortalPost $post) => $post->title,
                'detail' => fn (PortalPost $post) => $post->is_published ? 'Dipublikasikan' : 'Draft',
                'url' => fn (PortalPost $post) => route('admin.posts.edit', $post),
            ],
            'products' => [
                'label' => 'Produk UMKM',
                'model' => LocalProduct::class,
                'fields' => ['name', 'business_name', 'owner_name', 'category'],
                'category' => 'category',
                'date' => 'created_at',
                'title' => fn (LocalProduct $product) => $product->name,
                'detail' => fn (LocalProduct $product) => $product->business_name,
                'url' => fn (LocalProduct $product) => route('admin.products.edit', $product),
            ],
            'attractions' => [
                'label' => 'Wisata dan potensi',
                'model' => LocalAttraction::class,
                'fields' => ['name', 'category', 'location', 'description'],
                'category' => 'category',
                'date' => 'created_at',
                'title' => fn (LocalAttraction $attraction) => $attraction->name,
                'detail' => fn (LocalAttraction $attraction) => $attraction->location,
                'url' => fn (LocalAttraction $attraction) => route('admin.attractions.edit', $attraction),
            ],
            'cash' => [
                'label' => 'Kas desa',
                'model' => CashTransaction::class,
                'fields' => ['category', 'description', 'type'],
                'category' => 'category',
                'date' => 'transacted_on',
                'title' => fn (CashTransaction $transaction) => $transaction->category,
                'detail' => fn (CashTransaction $transaction) => ucfirst($transaction->type).' · Rp '.number_format($transaction->amount, 0, ',', '.'),
                'url' => fn () => route('admin.cash.index'),
            ],
            'neighborhood_cash' => [
                'label' => 'Kas lingkungan',
                'model' => NeighborhoodCashTransaction::class,
                'fields' => ['category', 'description', 'type'],
                'category' => 'category',
                'date' => 'transacted_on',
                'title' => fn (NeighborhoodCashTransaction $transaction) => $transaction->category,
                'detail' => fn (NeighborhoodCashTransaction $transaction) => ucfirst($transaction->type).' · Rp '.number_format($transaction->amount, 0, ',', '.'),
                'url' => fn () => route('admin.neighborhood-finance.index'),
            ],
            'neighborhoods' => [
                'label' => 'Lingkungan',
                'model' => Neighborhood::class,
                'fields' => ['name', 'leader_name', 'address_label'],
                'category' => 'type',
                'date' => 'created_at',
                'title' => fn (Neighborhood $neighborhood) => $neighborhood->name,
                'detail' => fn (Neighborhood $neighborhood) => 'Unit '.strtoupper($neighborhood->type),
                'url' => fn () => route('admin.neighborhoods.index'),
            ],
            'dues' => [
                'label' => 'Tagihan warga',
                'model' => Dues::class,
                'fields' => ['month_year', 'status'],
                'category' => 'status',
                'date' => 'created_at',
                'title' => fn (Dues $due) => 'Tagihan '.$due->month_year,
                'detail' => fn (Dues $due) => 'Status: '.$due->status.' · Rp '.number_format($due->amount, 0, ',', '.'),
                'url' => fn () => route('admin.dues.index'),
                'relatedSearch' => fn (Builder $query, string $term) => $query->orWhereHas('user', fn (Builder $user) => $user->where('name', 'like', '%'.$term.'%')),
            ],
            'dues_types' => [
                'label' => 'Jenis tagihan',
                'model' => DuesType::class,
                'fields' => ['name', 'description', 'period'],
                'category' => 'period',
                'date' => 'created_at',
                'title' => fn (DuesType $type) => $type->name,
                'detail' => fn (DuesType $type) => 'Rp '.number_format($type->amount, 0, ',', '.').' · '.$type->period,
                'url' => fn () => route('admin.dues.types.index'),
            ],
            'officials' => [
                'label' => 'Perangkat desa',
                'model' => VillageOfficial::class,
                'fields' => ['name', 'position'],
                'category' => 'position',
                'date' => 'created_at',
                'title' => fn (VillageOfficial $official) => $official->name,
                'detail' => fn (VillageOfficial $official) => $official->position,
                'url' => fn () => route('admin.officials.index'),
            ],
        ];
    }
}
