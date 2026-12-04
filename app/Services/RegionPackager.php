<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Collection;

class RegionPackager
{

    public function pack(Collection $services): ?array
    {
        $sorted = $services->sortBy('id')->values();

        if (! $sorted->contains(fn (Service $s) => $s->isPercentUnit())) {
            return null;
        }

        $regions = [];
        foreach ($sorted as $s) {
            if (! $s->isPercentUnit()) {
                $regions[] = ['full' => $s, 'pct' => null];
            }
        }

        foreach ($sorted as $s) {
            if (! $s->isPercentUnit()) {
                continue;
            }

            $target = null;
            $wanted = mb_strtolower($s->baseName());

            foreach ($regions as $i => $r) {
                if ($r['pct'] === null && $r['full'] && mb_strtolower($r['full']->nama_layanan) === $wanted) {
                    $target = $i;
                    break;
                }
            }
            if ($target === null) {
                foreach ($regions as $i => $r) {
                    if ($r['pct'] === null && $r['full'] && $r['full']->id < $s->id) {
                        $target = $i;
                    }
                }
            }

            if ($target === null) {
                $regions[] = ['full' => null, 'pct' => $s];
            } else {
                $regions[$target]['pct'] = $s;
            }
        }

        usort($regions, fn ($a, $b) => ($a['full'] ?? $a['pct'])->id <=> ($b['full'] ?? $b['pct'])->id);

        return $regions;
    }
}
