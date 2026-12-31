<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use RuntimeException;

#[Signature('routing:build')]
#[Description('Build a cycling graph')]
class BuildGraph extends Command
{
    public function handle(): int
    {
        $input = storage_path('app/mapdata/osm.json');
        $output = storage_path('app/mapdata/graph.json');

        $this->line("Input file: {$input}");

        if (!is_file($input)) {
            $this->error("OSM input file not found");
            return self::FAILURE;
        }

        $contents = file_get_contents($input);

        if ($contents === false) {
            $this->error('Could not read the OSM input file');
            return self::FAILURE;
        }

        $data = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
        $elements = $data['elements'] ?? [];

        if (!is_array($elements)) {
            $this->error('Invalid input file');

            return self::FAILURE;
        }

        $locations = [];
        $ways = [];

        foreach ($elements as $element) {
            if (($element['type'] ?? null) === 'node') {
                $locations[(string) $element['id']] = [
                    'lat' => (float) $element['lat'],
                    'lon' => (float) $element['lon'],
                ];
            }

            if (($element['type'] ?? null) === 'way') {
                $ways[] = $element;
            }
        }

        $nodes = [];
        $edges = [];

        foreach ($ways as $way) {
            $tags = $way['tags'] ?? [];

            if (!$this->allowsWay($tags)) {
                continue;
            }

            $wayNodes = array_map('strval', $way['nodes'] ?? []);
            $direction = $this->direction($tags);

            for ($i = 0; $i < count($wayNodes) - 1; $i++) {
                $first = $wayNodes[$i];
                $second = $wayNodes[$i + 1];

                if (!isset($locations[$first], $locations[$second])) {
                    continue;
                }

                $distance = $this->distance($locations[$first], $locations[$second]);

                if ($direction >= 0) {
                    $edges[$first][] = ['to' => $second, 'meters' => $distance];
                    $nodes[$first] = $locations[$first];
                    $nodes[$second] = $locations[$second];
                }

                if ($direction <= 0) {
                    $edges[$second][] = ['to' => $first, 'meters' => $distance];
                    $nodes[$first] = $locations[$first];
                    $nodes[$second] = $locations[$second];
                }
            }
        }

        if ($nodes === []) {
            $this->error('No nodes found');

            return self::FAILURE;
        }

        $directory = dirname($output);

        if (!is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new RuntimeException("Could not create directory");
        }

        $edgeCount = 0;

        foreach ($edges as $connections) {
            $edgeCount += count($connections);
        }

        $handle = fopen($output, 'wb');

        if ($handle === false) {
            throw new RuntimeException("Could not open output file: {$output}");
        }

        try {
            fwrite($handle, '{"nodes":{');

            $first = true;

            foreach ($nodes as $id => $location) {
                if (!$first) {
                    fwrite($handle, ',');
                }

                fwrite(
                    $handle,
                    json_encode((string) $id, JSON_THROW_ON_ERROR)
                    . ':'
                    . json_encode($location, JSON_THROW_ON_ERROR)
                );

                $first = false;
            }

            fwrite($handle, '},"edges":{');

            $first = true;

            foreach ($edges as $id => $connections) {
                if (!$first) {
                    fwrite($handle, ',');
                }

                fwrite(
                    $handle,
                    json_encode((string) $id, JSON_THROW_ON_ERROR)
                    . ':'
                    . json_encode($connections, JSON_THROW_ON_ERROR)
                );

                $first = false;
            }

            fwrite($handle, '}}');
        } finally {
            fclose($handle);
        }

        $this->line('Graph is built with nodes #: '.count($nodes));

        return self::SUCCESS;
    }

    private function allowsWay(array $tags): bool
    {
        $highway = $tags['highway'] ?? null;
        $bicycle = $tags['bicycle'] ?? null;
        $access = $tags['access'] ?? null;

        $allowedHighways = [
            'cycleway',
            'path',
            'residential',
            'living_street',
            'service',
            'unclassified',
            'track',
            'tertiary',
            'tertiary_link',
            'secondary',
            'secondary_link',
            'primary',
            'primary_link',
            'pedestrian',
            'footway',
        ];

        if (!in_array($highway, $allowedHighways, true)) {
            return false;
        }

        if (in_array($bicycle, ['no', 'private', 'dismount', 'use_sidepath'], true)) {
            return false;
        }

        $explicitlyBikeAllowed = in_array($bicycle, ['yes', 'designated', 'permissive'], true);

        if (in_array($access, ['no', 'private'], true) && ! $explicitlyBikeAllowed) {
            return false;
        }

        if (in_array($highway, ['footway', 'pedestrian'], true) && ! $explicitlyBikeAllowed) {
            return false;
        }

        return true;
    }

    private function direction(array $tags): int
    {
        $oneway = $tags['oneway:bicycle'] ?? $tags['oneway'] ?? null;

        if ($oneway === null && ($tags['junction'] ?? null) === 'roundabout') {
            $oneway = 'yes';
        }

        return match ($oneway) {
            'yes', '1', 'true' => 1,
            '-1' => -1,
            default => 0,
        };
    }

    private function distance(array $first, array $second): float
    {
        $lat1 = deg2rad($first['lat']);
        $lat2 = deg2rad($second['lat']);
        $deltaLat = $lat2 - $lat1;
        $deltaLon = deg2rad($second['lon'] - $first['lon']);

        $a = sin($deltaLat / 2) ** 2
            + cos($lat1) * cos($lat2) * sin($deltaLon / 2) ** 2;

        return 2 * 6_371_000 * asin(min(1, sqrt($a)));
    }
}
