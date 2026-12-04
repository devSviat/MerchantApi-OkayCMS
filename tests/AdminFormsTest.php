<?php

namespace Modules\Sviat\MerchantApi;

use Okay\Modules\Sviat\MerchantApi\Backend\Controllers\MerchantApiAdmin;
use PHPUnit\Framework\TestCase;

class AdminFormsTest extends TestCase
{
    /** Наступний запуск може замінити заблоковані видалення іншим набором тієї самої довжини. */
    public function testDeletesFingerprintTellsSetsOfTheSameSizeApart(): void
    {
        $shown = MerchantApiAdmin::deletesFingerprint(['101', '102']);

        self::assertSame($shown, MerchantApiAdmin::deletesFingerprint(['101', '102']));
        self::assertNotSame($shown, MerchantApiAdmin::deletesFingerprint(['101', '103']));
        self::assertNotSame($shown, MerchantApiAdmin::deletesFingerprint(['1011', '02']));
    }

    /** backend/index.php записує POST lang_id у мову адмінки менеджера — для будь-якого контролера. */
    public function testFormsDoNotPostTheAdminLanguageField(): void
    {
        $tpl = (string) file_get_contents(dirname(__DIR__, 4) . '/Okay/Modules/Sviat/MerchantApi/Backend/design/html/merchant_api.tpl');

        self::assertStringNotContainsString('name="lang_id"', $tpl);
        self::assertSame(2, substr_count($tpl, 'name="ma_lang_id"'));
    }
}
