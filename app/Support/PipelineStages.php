<?php

namespace App\Support;

use App\Models\LeadPipeline;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Turns the pipeline counts into dashboard cards.
 */
class PipelineStages
{
    // One matching set for every company, given out in stage order, so the
    // dashboard looks the same whatever colours are saved in Lead Pipeline.
    // Each entry is [top, bottom] of the card gradient; true means dark text.
    private const COLORS = [
        ['#3c74cb', '#2b5392'],       // blue
        ['#e0a100', '#c99000', true], // gold
        ['#7a5bd0', '#574195'],       // violet
        ['#157f8a', '#0f5b63'],       // teal
        ['#e07a2f', '#c96d2a', true], // orange
        ['#a8487f', '#79345b'],       // plum
        ['#566a86', '#3e4c60'],       // slate
        ['#4f5cb8', '#384284'],       // indigo
        ['#2a7ba3', '#1e5975'],       // ocean
        ['#8f6245', '#674732'],       // clay
    ];
    private const RESULT_COLORS = [
        'deal-done' => ['#26824c', '#1b5e37'],
        'deal-cancel' => ['#c4445a', '#8d3141'],
    ];

    // Icons for stages that have none, or still have the default one.
    private const DEFAULT_ICON = '/\bfa-(plus|check|xmark|file)(?![\w-])/';
    private const ICONS = [
        'new-lead' => 'fa-user-plus',
        'deal-done' => 'fa-trophy',
        'cancel' => 'fa-ban',
        'payment' => 'fa-indian-rupee-sign',
        'produc' => 'fa-gears',
        'develop' => 'fa-gears',
        'dispatch' => 'fa-truck',
        'deliver' => 'fa-truck',
        'test' => 'fa-vial',
        'remind' => 'fa-bell',
        'demo' => 'fa-display',
        'quot' => 'fa-file-invoice',
        'negotia' => 'fa-handshake',
        'meeting' => 'fa-handshake',
        'contact' => 'fa-phone',
        'follow' => 'fa-phone',
    ];

    /** @param callable $link fn (string $slug): string */
    public static function build($piplines, callable $link): array
    {
        $total = (int) collect($piplines)->sum('status_count');
        $next = 0;
        $stages = [];

        foreach ($piplines as $pipline) {
            $slug = Str::slug($pipline->pipeline_name);
            $colors = self::RESULT_COLORS[$slug]
                ?? self::COLORS[$next++ % count(self::COLORS)];
            $count = (int) $pipline->status_count;

            $stages[] = [
                'name' => Str::ucfirst($pipline->pipeline_name),
                'slug' => $slug,
                'count' => $count,
                'share' => $total ? round($count / $total * 100) : 0,
                'icon' => self::icon((string) $pipline->icon, $slug),
                'color' => $colors[0],
                'shade' => $colors[1],
                'darkText' => $colors[2] ?? false,
                'url' => $link($slug),
            ];
        }

        return $stages;
    }

    /** Colour of one stage of the signed-in company, the same as on its dashboard card. */
    public static function colorOf(?string $name): string
    {
        static $colors = [];

        $companyId = Auth::guard('web_employees')->user()->company_id ?? 0;
        if (!isset($colors[$companyId])) {
            $colors[$companyId] = [];
            $next = 0;
            foreach (LeadPipeline::where('company_id', $companyId)->orderBy('pipeline_id')->pluck('pipeline_name') as $stage) {
                $slug = Str::slug($stage);
                $colors[$companyId][$slug] ??= (self::RESULT_COLORS[$slug] ?? self::COLORS[$next++ % count(self::COLORS)])[0];
            }
        }

        return $colors[$companyId][Str::slug((string) $name)] ?? '#566a86';
    }

    /** Keeps an icon chosen in Lead Pipeline, otherwise picks one from the stage name. */
    private static function icon(string $saved, string $slug): string
    {
        if (trim($saved) !== '' && !preg_match(self::DEFAULT_ICON, $saved)) {
            return $saved;
        }

        foreach (self::ICONS as $word => $icon) {
            if (Str::contains($slug, $word)) {
                return '<i class="fa-solid ' . $icon . '"></i>';
            }
        }

        return $saved ?: '<i class="fa-solid fa-layer-group"></i>';
    }

    /** Rupees with Indian digit grouping: 1066000 becomes ₹10,66,000. */
    public static function rupees($amount): string
    {
        $digits = (string) round((float) $amount);
        $lastThree = substr($digits, -3);
        $rest = substr($digits, 0, -3);

        return '₹' . ($rest === '' || $rest === false
            ? $lastThree
            : preg_replace('/\B(?=(\d{2})+$)/', ',', $rest) . ',' . $lastThree);
    }
}
