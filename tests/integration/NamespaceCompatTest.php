<?php

namespace ErnestDefoe\Ladder\Tests\integration;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The namespace was Ernestdefoe\Ladder\ before it became ErnestDefoe\Ladder\. A fresh PHP process (nothing loaded yet, as for a
 * queued job or another extension's first reference) must still load the old spelling, as the same class.
 */
class NamespaceCompatTest extends TestCase
{
    #[Test]
    public function the_old_namespace_still_loads_as_the_same_class(): void
    {
        $code = 'require '.var_export(dirname(__DIR__, 2).'/vendor/autoload.php', true).';'
            .' $old = '.var_export('Ernestdefoe\Ladder\InheritPermissions', true).';'
            .' echo class_exists($old) ? (new ReflectionClass($old))->getName() : "missing";';
        exec(escapeshellarg(PHP_BINARY).' -r '.escapeshellarg($code), $out, $rc);

        $this->assertSame(0, $rc);
        $this->assertSame(\ErnestDefoe\Ladder\InheritPermissions::class, implode('', $out));
    }
}
