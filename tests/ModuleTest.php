<?php

declare(strict_types=1);

namespace HiTechCloud\FOSSBilling\Module\Tests;

use HiTechCloud\FOSSBilling\Testing\ModuleTestCase;

/** Shared lifecycle suite (mock HTTP) run against this module's generated Service class. */
final class ModuleTest extends ModuleTestCase
{
    protected function serviceClass(): string
    {
        return \Box\Mod\Servicehitechcloudgpu\Service::class;
    }

    public function testModuleFilesAreGenerated(): void
    {
        $dir = dirname(__DIR__) . '/src/Servicehitechcloudgpu';
        $manifest = json_decode((string) file_get_contents($dir . '/manifest.json'), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('servicehitechcloudgpu', $manifest['id']);
        foreach (['admin/mod_servicehitechcloudgpu_settings', 'admin/mod_servicehitechcloudgpu_config', 'admin/mod_servicehitechcloudgpu_manage', 'client/mod_servicehitechcloudgpu_manage'] as $tpl) {
            $content = (string) file_get_contents($dir . '/templates/' . $tpl . '.html.twig');
            self::assertStringNotContainsString('{{GROUP}}', $content);
            self::assertStringNotContainsString('{servicehitechcloudgpu}', $content);
        }
        self::assertSame('gpu', \Box\Mod\Servicehitechcloudgpu\Service::GROUP);
    }
}
