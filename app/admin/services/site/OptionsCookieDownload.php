<?php

namespace app\admin\services\site;

use Ledc\Element\Decorator;

class OptionsCookieDownload extends Decorator
{
    public function html(): string
    {
        return $this->generate->html() . <<<'HTML'

            <div class="layui-form-item">
                <label class="layui-form-label">Cookie 直下</label>
                <div class="layui-input-block">
                    <input type="hidden" name="options[cookie_download]" value="0">
                    <input type="checkbox" id="cookie_download_switch" lay-filter="cookie_download" lay-skin="switch" title="开启|关闭" disabled>
                    <div class="layui-form-mid layui-text-em">填写 Cookie 后可开启。直下时跳过签名和 Passkey，RSS 配置不变。</div>
                </div>
            </div>

HTML;
    }

    public function js(): string
    {
        return $this->generate->js() . PHP_EOL . <<<'JS'
        const cookieInput = $('#cookie_required_input');
        const cookieSwitch = $('#cookie_download_switch');
        const cookieMode = $('input[name="options[cookie_download]"]');
        const initialMode = cookieMode.val();
        const credentials = $('input[name="options[passkey]"], input[name="options[uid]"], input[name="options[downhash]"]');

        function syncCookieDownload() {
            const available = !!cookieInput.val().trim();
            const enabled = available && cookieMode.val() === '1';
            cookieMode.val(enabled ? '1' : '0');
            cookieSwitch.prop('disabled', !available).prop('checked', enabled);
            credentials.prop('required', !enabled).attr('lay-verify', enabled ? null : 'required');
            credentials.closest('.layui-form-item').find('label').toggleClass('required', !enabled);
            form.render('checkbox');
        }

        form.on('switch(cookie_download)', function () {
            cookieMode.val(this.checked ? '1' : '0');
            syncCookieDownload();
        });
        cookieInput.on('input change', syncCookieDownload);
        cookieInput.closest('form').on('reset', () => setTimeout(() => {
            cookieMode.val(initialMode);
            syncCookieDownload();
        }, 0));
        syncCookieDownload();
JS;
    }
}
