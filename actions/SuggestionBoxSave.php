<?php
namespace Modules\SuggestionBox\Actions;

require_once dirname(__DIR__) . '/lib/I18n.php';

use CController,
    CControllerResponseData,
    CWebUser;
use Modules\SuggestionBox\Lib\I18n;

class SuggestionBoxSave extends CController {

    protected function init(): void {
        $this->disableCsrfValidation();
    }

    protected function checkInput(): bool {
        $fields = [
            'suggestionid' => 'int32',
            'title'        => 'required|string',
            'description'  => 'string',
            'tags'         => 'string',
        ];
        return $this->validateInput($fields);
    }

    protected function checkPermissions(): bool {
        return (int) CWebUser::$data['userid'] > 0;
    }

    protected function doAction(): void {
        $userid       = (int) CWebUser::$data['userid'];
        $suggestionid = (int) $this->getInput('suggestionid', 0);
        $title        = trim($this->getInput('title', ''));
        $description  = trim($this->getInput('description', ''));
        $tagsRaw      = trim($this->getInput('tags', ''));
        $isEdit       = $suggestionid > 0;

        if ($title === '') {
            $this->setResponse(new CControllerResponseData([
                'main_block' => json_encode(['success' => false, 'error' => I18n::t('msg_title_required')])
            ]));
            return;
        }

        if ($isEdit) {
            // Super Admin pode editar qualquer sugestão; o autor pode editar a própria.
            $sug = \DBfetch(\DBselect(
                'SELECT suggestionid, userid FROM zbx_suggestions WHERE suggestionid=' . $suggestionid
            ));
            if (!$sug) {
                $this->setResponse(new CControllerResponseData([
                    'main_block' => json_encode(['success' => false, 'error' => I18n::t('err_suggestion_not_found')])
                ]));
                return;
            }

            $currentUser = \DBfetch(\DBselect(
                'SELECT r.type FROM users u JOIN role r ON r.roleid=u.roleid WHERE u.userid=' . $userid
            ));
            $isSuperAdmin = $currentUser && (int)$currentUser['type'] === 3;
            $isAuthor     = (int)$sug['userid'] === $userid;

            if (!$isSuperAdmin && !$isAuthor) {
                $this->setResponse(new CControllerResponseData([
                    'main_block' => json_encode(['success' => false, 'error' => I18n::t('err_no_permission')])
                ]));
                return;
            }
        }

        \DBstart();
        $ok = true;

        if ($isEdit) {
            $newId = $suggestionid;
            $ok = $ok && \DBexecute(
                'UPDATE zbx_suggestions SET title=' . zbx_dbstr($title) .
                ', description=' . zbx_dbstr($description) .
                ' WHERE suggestionid=' . $newId
            );
            $ok = $ok && \DBexecute('DELETE FROM zbx_suggestion_tags WHERE suggestionid=' . $newId);
        } else {
            $row = \DBfetch(\DBselect('SELECT MAX(suggestionid) AS maxid FROM zbx_suggestions'));
            $newId = ($row && $row['maxid'] !== null) ? (int)$row['maxid'] + 1 : 1;

            $ok = $ok && \DBexecute(
                'INSERT INTO zbx_suggestions (suggestionid, userid, title, description, created_at)' .
                ' VALUES (' . $newId . ',' . $userid . ',' .
                zbx_dbstr($title) . ',' . zbx_dbstr($description) . ',' .
                zbx_dbstr(date('Y-m-d H:i:s')) . ')'
            );
        }

        if ($ok && $tagsRaw !== '') {
            $tags = array_unique(array_filter(array_map('trim', explode(',', $tagsRaw))));
            foreach ($tags as $tag) {
                $tag = mb_strtolower(mb_substr($tag, 0, 50));
                if ($tag === '') continue;
                $tRow = \DBfetch(\DBselect('SELECT MAX(tagid) AS maxid FROM zbx_suggestion_tags'));
                $tagId = ($tRow && $tRow['maxid'] !== null) ? (int)$tRow['maxid'] + 1 : 1;
                $ok = $ok && \DBexecute(
                    'INSERT INTO zbx_suggestion_tags (tagid, suggestionid, tag)' .
                    ' VALUES (' . $tagId . ',' . $newId . ',' . zbx_dbstr($tag) . ')'
                );
            }
        }

        \DBend($ok);

        $this->setResponse(new CControllerResponseData([
            'main_block' => json_encode([
                'success'      => $ok,
                'suggestionid' => $ok ? $newId : null,
                'editing'      => $isEdit,
                'error'        => $ok ? null : ($isEdit ? I18n::t('err_update_suggestion') : I18n::t('err_save_suggestion')),
            ])
        ]));
    }
}
