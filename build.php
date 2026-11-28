<?php
// Builds the static site for Vercel: renders index.php to public/index.html
// and copies assets/ next to it. Run after every content or design change:
//
//     php build.php          (with XAMPP: C:\xampp\php\php.exe build.php)

$root = __DIR__;
$out = $root . '/public';

function copy_dir(string $from, string $to): int
{
    $count = 0;
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($items as $item) {
        $target = $to . '/' . substr($item->getPathname(), strlen($from) + 1);
        if ($item->isDir()) {
            is_dir($target) || mkdir($target, 0777, true);
        } else {
            is_dir(dirname($target)) || mkdir(dirname($target), 0777, true);
            copy($item->getPathname(), $target);
            $count++;
        }
    }
    return $count;
}

// Render the page, turning any PHP warning into a build failure.
set_error_handler(function (int $no, string $msg, string $file, int $line) {
    throw new ErrorException($msg, 0, $no, $file, $line);
});
ob_start();
require $root . '/index.php';
$html = ob_get_clean();
restore_error_handler();

is_dir($out) || mkdir($out, 0777, true);
file_put_contents($out . '/index.html', $html);
$files = copy_dir($root . '/assets', $out . '/assets');

echo "Built public/index.html (" . round(strlen($html) / 1024) . " KB) and copied {$files} asset files.\n";
if (!$site['web3forms_key']) {
    echo "Note: no Web3Forms key in includes/data.php yet, so the contact form won't send.\n";
}
