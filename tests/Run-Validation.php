<?php

$projectRoot = realpath(__DIR__ . '/..');
if ($projectRoot === false) {
    fwrite(STDERR, "Could not find the project root.\n");
    exit(1);
}

$phpBinary = PHP_BINARY ?: 'php';
$phpFiles = [];
$directory = new RecursiveDirectoryIterator(
    $projectRoot,
    FilesystemIterator::SKIP_DOTS
);

foreach (new RecursiveIteratorIterator($directory) as $file) {
    if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
        $phpFiles[] = $file->getPathname();
    }
}

sort($phpFiles, SORT_STRING);

if (count($phpFiles) === 0) {
    fwrite(STDERR, "No PHP files were found under {$projectRoot}.\n");
    exit(1);
}

function runCommand(array $command): array
{
    $process = proc_open(
        $command,
        [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ],
        $pipes
    );

    if (!is_resource($process)) {
        return [1, '', 'Could not start PHP.'];
    }

    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);

    return [$exitCode, $stdout, $stderr];
}

echo 'Checking syntax in ' . count($phpFiles) . " PHP files...\n";
foreach ($phpFiles as $phpFile) {
    [$exitCode, $stdout, $stderr] = runCommand([$phpBinary, '-l', $phpFile]);
    echo trim($stdout);
    if ($exitCode !== 0) {
        fwrite(STDERR, trim($stderr));
        fwrite(STDERR, "\nPHP syntax check failed: {$phpFile}\n");
        exit(1);
    }
}

echo "\nRunning input validation tests...\n";
[$exitCode, $stdout, $stderr] = runCommand([
    $phpBinary,
    __DIR__ . '/validation_test.php',
]);
echo $stdout;
fwrite(STDERR, $stderr);
if ($exitCode !== 0) {
    fwrite(STDERR, "Input validation tests failed.\n");
    exit(1);
}

echo "\nAll project validation checks passed.\n";
