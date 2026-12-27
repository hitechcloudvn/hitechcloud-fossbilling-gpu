<?php

declare(strict_types=1);

namespace Box\Mod\Servicehitechcloudgpu\Api;

require_once dirname(__DIR__) . '/vendor/autoload.php';

/** Client API: client/servicehitechcloudgpu/<method>. */
class Client extends \FOSSBilling\Api\AbstractApi
{
    use \HiTechCloud\FOSSBilling\ClientApiTrait;
}
