<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\MessageRepository;

final class MessageController extends AdminBaseController
{
    public function index(Request $request): void
    {
        $filter = $request->query('status');
        $filterStr = is_string($filter) && in_array($filter, ['unread', 'read', 'archived'], true) ? $filter : null;

        $repo = new MessageRepository();
        $messages = $repo->all($filterStr);

        $selected = null;
        $viewId = $request->query('view');
        if (is_numeric($viewId)) {
            $selected = $repo->find((int) $viewId);
            if ($selected && $selected['status'] === 'unread') {
                $repo->updateStatus((int) $viewId, 'read');
                $selected['status'] = 'read';
            }
        }

        $this->renderAdmin($request, 'admin/messages', [
            'messages' => $messages,
            'selected' => $selected,
            'statusFilter' => $filterStr,
        ], 'Messages — Admin | MIHIR PORTFOLIO');
    }

    public function updateStatus(Request $request, string $id): void
    {
        $status = (string) $request->input('status', 'read');
        (new MessageRepository())->updateStatus((int) $id, $status);
        $this->auth->logActivity($this->auth->id(), 'message_status', 'contact_messages', (int) $id, 'Marked message as ' . $status, $request->ip());
        Session::flash('success', 'Message status updated.');
        Response::redirect('/admin/messages');
    }

    public function delete(Request $request, string $id): void
    {
        (new MessageRepository())->delete((int) $id);
        $this->auth->logActivity($this->auth->id(), 'message_delete', 'contact_messages', (int) $id, 'Deleted message', $request->ip());
        Session::flash('success', 'Message deleted.');
        Response::redirect('/admin/messages');
    }
}
