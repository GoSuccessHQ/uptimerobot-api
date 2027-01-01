<?php

declare(strict_types=1);

/**
 * A server that keeps connections open, unlike PHP's built-in one. It records
 * every request together with the number of its connection:
 *
 * - GET /log returns what was recorded and clears it;
 * - /lost is processed, but the first time the connection is closed without an
 *   answer; repeated, a DELETE answers 404 and any other method 200;
 * - everything else answers 200.
 *
 * It picks a free port itself and prints it, so that no other process can take
 * the port in the meantime.
 */
$listener = stream_socket_server('tcp://127.0.0.1:0');

if ($listener === false) {
    exit(1);
}

echo substr((string) strrchr((string) stream_socket_get_name($listener, false), ':'), 1), "\n";

/** @var array<int, resource> $connections */
$connections = [];
/** @var array<int, string> $buffers */
$buffers = [];
/** @var list<array{string, string, int}> $log */
$log = [];
$lost = false;
$accepted = 0;

while (true) {
    $read = ['listener' => $listener, ...array_combine(array_map(static fn(int $id): string => "c{$id}", array_keys($connections)), $connections)];
    $write = $except = null;

    if (stream_select($read, $write, $except, null) === false) {
        exit(1);
    }

    foreach ($read as $key => $stream) {
        if ($key === 'listener') {
            $connection = stream_socket_accept($listener);

            if ($connection !== false) {
                $connections[++$accepted] = $connection;
                $buffers[$accepted] = '';
            }

            continue;
        }

        $id = (int) substr((string) $key, 1);
        $chunk = fread($stream, 65_536);

        if ($chunk === false || $chunk === '') {
            fclose($stream);
            unset($connections[$id], $buffers[$id]);

            continue;
        }

        $buffers[$id] .= $chunk;
        $end = strpos($buffers[$id], "\r\n\r\n");

        if ($end === false) {
            continue;
        }

        $head = substr($buffers[$id], 0, $end);
        $length = preg_match('/^content-length: (\d+)/im', $head, $match) === 1 ? (int) $match[1] : 0;

        if (strlen($buffers[$id]) - $end - 4 < $length) {
            continue;
        }

        $buffers[$id] = '';
        [$method, $path] = explode(' ', $head);
        $status = '200 OK';
        $answer = '{}';

        if ($path === '/log') {
            $answer = json_encode($log, JSON_THROW_ON_ERROR);
            $log = [];
            $lost = false;
        } else {
            $log[] = [$method, $path, $id];

            if ($path === '/lost' && !$lost) {
                $lost = true;
                fclose($stream);
                unset($connections[$id], $buffers[$id]);

                continue;
            }

            if ($path === '/lost' && $method === 'DELETE') {
                $status = '404 Not Found';
            }
        }

        fwrite($stream, "HTTP/1.1 {$status}\r\nContent-Type: application/json\r\nContent-Length: " . strlen($answer) . "\r\n\r\n{$answer}");
    }
}
