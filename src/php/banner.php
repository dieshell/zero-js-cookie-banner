<?php
declare(strict_types=1);

function zj_render_cookie_banner(string $policyUrl = '/cookie-policy'): void
{
    if (zj_get_consent() !== null) {
        return;
    }

    $currentUri = htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES, 'UTF-8');
    $safePolicy = htmlspecialchars($policyUrl, ENT_QUOTES, 'UTF-8');
    ?>
    <aside class="zj-cb" role="region" aria-label="Cookie preferences">
        <div class="zj-cb__inner">
            <p class="zj-cb__text">
                We use essential cookies to keep the site secure and functional.
                You can accept optional cookies or keep essential cookies only. See our
                <a class="zj-cb__link" href="<?= $safePolicy ?>">Cookie Policy</a>.
            </p>
            <form class="zj-cb__actions" method="post" action="<?= $currentUri ?>">
                <input type="hidden" name="zj_redirect" value="<?= $currentUri ?>">
                <button type="submit" name="zj_consent_action" value="essential" class="zj-cb__btn zj-cb__btn--secondary">
                    Essential only
                </button>
                <button type="submit" name="zj_consent_action" value="all" class="zj-cb__btn zj-cb__btn--primary">
                    Accept all
                </button>
            </form>
        </div>
    </aside>
    <?php
}

function zj_render_reset_button(string $label = 'Cookie settings'): void
{
    $currentUri = htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES, 'UTF-8');
    $safeLabel  = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
    ?>
    <form class="zj-cb-reset" method="post" action="<?= $currentUri ?>">
        <input type="hidden" name="zj_redirect" value="<?= $currentUri ?>">
        <button type="submit" name="zj_consent_action" value="reset" class="zj-cb-reset__btn">
            <?= $safeLabel ?>
        </button>
    </form>
    <?php
}
