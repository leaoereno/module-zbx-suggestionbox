<?php
namespace Modules\SuggestionBox;

require_once __DIR__ . '/lib/I18n.php';

use Zabbix\Core\CModule;
use APP;
use CMenuItem;
use CWebUser;
use Modules\SuggestionBox\Lib\I18n;

class Module extends CModule {

    public function init(): void {
        // Guard umbrella Informativos
        if (defined('ZBX_INFORMATIVOS_ACTIVE') && ZBX_INFORMATIVOS_ACTIVE === true) { return; }

        // Menu Serviços → Suggestion Box / Central de Idéias para todos os usuários
        APP::Component()->get('menu.main')
            ->findOrAdd(_('Services'))
            ->getSubmenu()
            ->add((new CMenuItem(I18n::t('menu_suggestion_box')))
                ->setAction('suggestion.box.list')
            );

        // Menu Administração → Suggestions Report apenas para Super Admin (role.type = 3)
        $userid = (int) CWebUser::$data['userid'];
        if ($userid > 0) {
            $user = \DBfetch(\DBselect(
                'SELECT r.type FROM users u JOIN role r ON r.roleid=u.roleid WHERE u.userid=' . $userid
            ));
            if ($user && (int)$user['type'] === 3) {
                APP::Component()->get('menu.main')
                    ->findOrAdd(_('Administration'))
                    ->getSubmenu()
                    ->add((new CMenuItem(I18n::t('menu_suggestions_report')))
                        ->setAction('suggestion.box.report')
                    );
            }
        }
    }
}
