<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use Vented\ActionBatch;
use Vented\Vented;

it('discovers separately and stops before submitting a mutation or touching the next app', function () {
    $reply = static fn (string $id, string $builtin, array $result): array => [
        'data' => ['type' => 'action_runs', 'id' => $id, 'attributes' => [
            'status' => ['label' => 'Succeeded', 'tone' => 'success', 'transitional' => false, 'value' => 'succeeded'],
            'can_cancel' => false, 'generation' => 3, 'builtin' => $builtin, 'result' => $result,
        ]],
    ];
    $offer = ['id' => 'usage', 'publisher' => 'vented', 'revision' => '1', 'mutating' => false];
    Http::fakeSequence()
        ->push($reply('first', 'discover', ['actions' => [$offer]]))
        ->push($reply('second', 'usage', ['bytes_used' => 123]))
        ->push($reply('third', 'discover', ['actions' => [[...$offer, 'mutating' => true]]]));
    $batch = new ActionBatch(app(Vented::class), 'project', 'production', ['one', 'two', 'three'], 'usage');
    expect(fn () => $batch->run())->toThrow(RuntimeException::class, 'No eligible diagnostic offered by app two.');
    Http::assertSentCount(3);
    Http::assertSent(fn ($request) => data_get($request->data(), 'data.attributes.discovery_id') === 'first');
});
