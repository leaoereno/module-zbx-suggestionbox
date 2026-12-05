<?php declare(strict_types=1);
namespace Modules\SuggestionBox\Lib;

/**
 * Traduz as strings proprias do modulo (nao fazem parte do catalogo gettext
 * do core do Zabbix, entao _() nao as traduz). O idioma segue o que o
 * usuario tem configurado no Zabbix (Profile > Language), com fallback para
 * o idioma padrao do sistema (Administration > General > GUI) e depois en_US.
 */
final class I18n {

    private const DEFAULT_LOCALE = 'en_US';

    private static ?string $locale = null;

    private static array $strings = [
        'en_US' => [
            // Menu (Module.php)
            'menu_suggestion_box'      => 'Suggestion Box',
            'menu_suggestions_report'  => 'Suggestions Report',

            // List view — header
            'app_title'                => 'Suggestion Box',
            'app_subtitle'             => 'Share ideas, vote for the best ones and help decide what gets built.',
            'btn_new_suggestion'       => 'New Suggestion',

            // List view — stats bar
            'stat_suggestion_singular'      => 'suggestion',
            'stat_suggestion_plural'        => 'suggestions',
            'stat_vote_recorded_singular'   => 'vote recorded',
            'stat_vote_recorded_plural'     => 'votes recorded',
            'link_view_full_report'         => 'View Full Report →',

            // List view — controls
            'placeholder_search'       => 'Search by title or description...',
            'label_sort'               => 'Sort:',
            'sort_most_voted'          => 'Most voted',
            'sort_most_recent'         => 'Most recent',
            'label_tags'               => 'Tags:',
            'clear_filter'             => '✕ Clear filter',

            // List view — empty state
            'empty_list'               => 'No suggestions found. Be the first to contribute!',

            // List view — card
            'title_remove_vote'        => 'Remove vote',
            'title_vote_idea'          => 'Vote for this idea',
            'btn_voted'                => 'Voted',
            'btn_vote'                 => 'Vote',
            'vote_singular'            => 'vote',
            'vote_plural'              => 'votes',
            'title_delete_suggestion'  => 'Delete suggestion',
            'title_edit_suggestion'    => 'Edit suggestion',
            'aria_close'               => 'Close',
            'no_description'          => 'No description.',

            // List view — view modal
            'footer_votes'             => 'Votes:',
            'btn_close'                => 'Close',

            // List view — new suggestion modal
            'modal_new_title'          => '💡 New Suggestion',
            'modal_edit_title'         => '✏️ Edit Suggestion',
            'field_title_label'        => 'Title',
            'placeholder_title'        => 'e.g.: Add a date filter to the alerts report',
            'field_description_label'  => 'Description',
            'placeholder_description'  => 'Describe your idea in detail: the problem it solves, how it could work, etc.',
            'field_tags_label'         => 'Tags',
            'placeholder_tags'         => 'dashboard, report, filter',
            'hint_tags'                => 'Separate tags with commas. E.g.: dashboard, alerts, performance',
            'btn_cancel'               => 'Cancel',
            'btn_publish'              => 'Publish Suggestion',
            'btn_publishing'           => 'Publishing...',
            'btn_save_changes'         => 'Save Changes',
            'btn_saving_changes'       => 'Saving...',

            // List view — toasts / confirms
            'msg_title_required'       => 'Title is required.',
            'msg_published_success'    => 'Suggestion published successfully! 🎉',
            'msg_updated_success'      => 'Suggestion updated successfully! ✅',
            'msg_save_error'           => 'Error saving.',
            'msg_connection_error'     => 'Connection error.',
            'msg_vote_registered'      => 'Vote recorded! 👍',
            'msg_vote_removed'         => 'Vote removed.',
            'msg_vote_error'           => 'Error voting.',
            'confirm_delete'           => 'Are you sure you want to delete this suggestion? This action cannot be undone.',
            'msg_deleted'              => 'Suggestion deleted.',

            // Report view
            'report_title'             => '📊 Suggestions Report',
            'report_subtitle'          => "Consolidated view of the team's most voted ideas.",
            'badge_super_admin'        => '⚡ Super Admin',
            'stat_total_suggestions'   => 'Total suggestions',
            'stat_total_votes'         => 'Recorded votes',
            'stat_avg_votes'           => 'Average votes',
            'stat_showing_now'         => 'Showing now',
            'label_show_top'           => 'Show top:',
            'option_suggestions_suffix'=> 'suggestions',
            'sorted_by_votes'          => 'sorted by votes',
            'btn_export_csv'           => 'Export CSV',
            'th_suggestion'            => 'Suggestion',
            'th_votes'                 => 'Votes',
            'th_author'                => 'Author',
            'th_date'                  => 'Date',
            'report_empty'             => 'No suggestions registered yet.',
            'csv_header_title'         => 'Title',
            'csv_header_description'  => 'Description',
            'csv_header_tags'          => 'Tags',
            'csv_header_votes'         => 'Votes',
            'csv_header_author'        => 'Author',
            'csv_header_date'          => 'Date',

            // Backend errors (shared between actions and views)
            'err_save_suggestion'      => 'Error saving suggestion.',
            'err_update_suggestion'    => 'Error updating suggestion.',
            'err_suggestion_not_found' => 'Suggestion not found.',
            'err_vote_register'        => 'Error registering vote.',
            'err_no_permission'        => 'No permission.',
            'err_delete'               => 'Error deleting.',
        ],
        'pt_BR' => [
            // Menu (Module.php)
            'menu_suggestion_box'      => 'Central de Idéias',
            'menu_suggestions_report'  => 'Central de Idéias',

            // List view — header
            'app_title'                => 'Central de Idéias',
            'app_subtitle'             => 'Compartilhe ideias, vote nas melhores e ajude a definir o que será desenvolvido.',
            'btn_new_suggestion'       => 'Nova Sugestão',

            // List view — stats bar
            'stat_suggestion_singular'      => 'sugestão',
            'stat_suggestion_plural'        => 'sugestões',
            'stat_vote_recorded_singular'   => 'voto registrado',
            'stat_vote_recorded_plural'     => 'votos registrados',
            'link_view_full_report'         => 'Ver Relatório Completo →',

            // List view — controls
            'placeholder_search'       => 'Buscar por título ou descrição...',
            'label_sort'               => 'Ordenar:',
            'sort_most_voted'          => 'Mais votados',
            'sort_most_recent'         => 'Mais recentes',
            'label_tags'               => 'Tags:',
            'clear_filter'             => '✕ Limpar filtro',

            // List view — empty state
            'empty_list'               => 'Nenhuma sugestão encontrada. Seja o primeiro a contribuir!',

            // List view — card
            'title_remove_vote'        => 'Remover voto',
            'title_vote_idea'          => 'Votar nesta ideia',
            'btn_voted'                => 'Votou',
            'btn_vote'                 => 'Votar',
            'vote_singular'            => 'voto',
            'vote_plural'              => 'votos',
            'title_delete_suggestion'  => 'Excluir sugestão',
            'title_edit_suggestion'    => 'Editar sugestão',
            'aria_close'               => 'Fechar',
            'no_description'          => 'Sem descrição.',

            // List view — view modal
            'footer_votes'             => 'Votos:',
            'btn_close'                => 'Fechar',

            // List view — new suggestion modal
            'modal_new_title'          => '💡 Nova Sugestão',
            'modal_edit_title'         => '✏️ Editar Sugestão',
            'field_title_label'        => 'Título',
            'placeholder_title'        => 'Ex: Adicionar filtro por data no relatório de alertas',
            'field_description_label'  => 'Descrição',
            'placeholder_description'  => 'Descreva sua ideia em detalhes: o problema que resolve, como poderia funcionar, etc.',
            'field_tags_label'         => 'Tags',
            'placeholder_tags'         => 'dashboard, relatório, filtro',
            'hint_tags'                => 'Separe as tags por vírgula. Ex: dashboard, alertas, performance',
            'btn_cancel'               => 'Cancelar',
            'btn_publish'              => 'Publicar Sugestão',
            'btn_publishing'           => 'Publicando...',
            'btn_save_changes'         => 'Salvar Alterações',
            'btn_saving_changes'       => 'Salvando...',

            // List view — toasts / confirms
            'msg_title_required'       => 'O título é obrigatório.',
            'msg_published_success'    => 'Sugestão publicada com sucesso! 🎉',
            'msg_updated_success'      => 'Sugestão atualizada com sucesso! ✅',
            'msg_save_error'           => 'Erro ao salvar.',
            'msg_connection_error'     => 'Erro de conexão.',
            'msg_vote_registered'      => 'Voto registrado! 👍',
            'msg_vote_removed'         => 'Voto removido.',
            'msg_vote_error'           => 'Erro ao votar.',
            'confirm_delete'           => 'Tem certeza que deseja excluir esta sugestão? Esta ação não pode ser desfeita.',
            'msg_deleted'              => 'Sugestão excluída.',

            // Report view
            'report_title'             => '📊 Relatório de Sugestões',
            'report_subtitle'          => 'Visão consolidada das ideias mais votadas pela equipe.',
            'badge_super_admin'        => '⚡ Super Administrador',
            'stat_total_suggestions'   => 'Sugestões totais',
            'stat_total_votes'         => 'Votos registrados',
            'stat_avg_votes'           => 'Média de votos',
            'stat_showing_now'         => 'Exibindo agora',
            'label_show_top'           => 'Exibir top:',
            'option_suggestions_suffix'=> 'sugestões',
            'sorted_by_votes'          => 'ordenadas por votos',
            'btn_export_csv'           => 'Exportar CSV',
            'th_suggestion'            => 'Sugestão',
            'th_votes'                 => 'Votos',
            'th_author'                => 'Autor',
            'th_date'                  => 'Data',
            'report_empty'             => 'Nenhuma sugestão cadastrada ainda.',
            'csv_header_title'         => 'Título',
            'csv_header_description'  => 'Descrição',
            'csv_header_tags'          => 'Tags',
            'csv_header_votes'         => 'Votos',
            'csv_header_author'        => 'Autor',
            'csv_header_date'          => 'Data',

            // Backend errors (shared between actions and views)
            'err_save_suggestion'      => 'Erro ao salvar sugestão.',
            'err_update_suggestion'    => 'Erro ao atualizar sugestão.',
            'err_suggestion_not_found' => 'Sugestão não encontrada.',
            'err_vote_register'        => 'Erro ao registrar voto.',
            'err_no_permission'        => 'Sem permissão.',
            'err_delete'               => 'Erro ao excluir.',
        ],
    ];

    /**
     * Detecta o idioma do usuario logado no Zabbix.
     * Prioridade: users.lang da sessao -> settings.default_lang -> en_US.
     * Qualquer variante de portugues (pt_BR, pt, pt_PT, ...) cai em pt_BR;
     * todo o resto (incluindo 'default' sem fallback resolvido) cai em en_US.
     */
    public static function locale(): string {
        if (self::$locale !== null) {
            return self::$locale;
        }

        $lang = self::sessionLang();

        if ($lang === '' || $lang === 'default') {
            $lang = self::systemDefaultLang();
        }

        return self::$locale = (stripos($lang, 'pt') === 0) ? 'pt_BR' : self::DEFAULT_LOCALE;
    }

    public static function t(string $key): string {
        $locale = self::locale();

        return self::$strings[$locale][$key]
            ?? self::$strings[self::DEFAULT_LOCALE][$key]
            ?? $key;
    }

    private static function sessionLang(): string {
        try {
            if (class_exists('CWebUser') && isset(\CWebUser::$data['lang'])) {
                return (string) \CWebUser::$data['lang'];
            }
        } catch (\Throwable $e) {
            // ignora e cai no fallback
        }

        return '';
    }

    private static function systemDefaultLang(): string {
        try {
            if (class_exists('CSettingsHelper') && method_exists('CSettingsHelper', 'get')) {
                return (string) \CSettingsHelper::get('default_lang');
            }
        } catch (\Throwable $e) {
            // ignora e cai no fallback
        }

        return '';
    }
}
