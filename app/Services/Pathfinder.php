<?php

namespace App\Services;

use RuntimeException;
use SplPriorityQueue;

class Pathfinder
{
    public function route(float $startLat, float $startLon, float $endLat, float $endLon): ?array
    {
        $path = storage_path('app/mapdata/graph.json');
        $contents = file_get_contents($path);

        if ($contents === false) {
            throw new RuntimeException('Could not read the routing graph');
        }

        $graph = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
        $nodes = $graph['nodes'] ?? null;
        $edges = $graph['edges'] ?? null;

        if (! is_array($nodes) || ! is_array($edges)) {
            throw new RuntimeException('Invalid graph format');
        }

        [$startId, $startDistance] = $this->nearestNode($nodes, $startLat, $startLon);
        [$endId, $endDistance] = $this->nearestNode($nodes, $endLat, $endLon);

        if ($startDistance > 10000 || $endDistance > 10000) {
            return null;
        }

        $distances = [$startId => 0.0];
        $previous = [];
        $visited = [];

        $queue = new SplPriorityQueue;
        $queue->setExtractFlags(SplPriorityQueue::EXTR_DATA);
        $queue->insert($startId, 0);

        while (! $queue->isEmpty()) {
            $current = (string) $queue->extract();

            if (isset($visited[$current])) {
                continue;
            }

            $visited[$current] = true;

            if ($current === $endId) {
                break;
            }

            foreach ($edges[$current] ?? [] as $edge) {
                $next = (string) $edge['to'];
                $newDistance = $distances[$current] + (float) $edge['meters'];

                if ($newDistance >= ($distances[$next] ?? INF)) {
                    continue;
                }

                $distances[$next] = $newDistance;
                $previous[$next] = $current;
                $queue->insert($next, -$newDistance);
            }
        }

        if (! isset($distances[$endId])) {
            return null;
        }

        $pathIds = [$endId];

        while (end($pathIds) !== $startId) {
            $parent = $previous[end($pathIds)] ?? null;

            if ($parent === null) {
                return null;
            }

            $pathIds[] = $parent;
        }

        $coordinates = [];

        foreach (array_reverse($pathIds) as $id) {
            $coordinates[] = [
                (float) $nodes[$id]['lon'],
                (float) $nodes[$id]['lat'],
            ];
        }

        return [
            'type' => 'Feature',
            'properties' => ['distance_meters' => $distances[$endId]],
            'geometry' => [
                'type' => 'LineString',
                'coordinates' => $coordinates,
            ],
        ];
    }

    private function nearestNode(array $nodes, float $lat, float $lon): array
    {
        $nearestId = null;
        $nearestDistance = INF;

        foreach ($nodes as $id => $node) {
            $distance = $this->distance($lat, $lon, (float) $node['lat'], (float) $node['lon']);

            if ($distance < $nearestDistance) {
                $nearestId = (string) $id;
                $nearestDistance = $distance;
            }
        }

        if ($nearestId === null) {
            throw new RuntimeException('The graph has no nodes');
        }

        return [$nearestId, $nearestDistance];
    }

    private function distance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $lat1 = deg2rad($lat1);
        $lat2 = deg2rad($lat2);

        $a = sin(($lat2 - $lat1) / 2) ** 2
            + cos($lat1) * cos($lat2) * sin(deg2rad($lon2 - $lon1) / 2) ** 2;

        return 2 * 6_371_000 * asin(min(1, sqrt($a)));
    }
}
