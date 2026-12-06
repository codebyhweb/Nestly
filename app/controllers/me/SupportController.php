<?php

namespace app\controllers\me;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\SupportTicket;
use app\models\TicketMessage;
use app\models\TicketAttachment;

class SupportController extends Controller
{
    public string $layout = 'me';

    public function __construct()
    {
        if (Auth::isGuest() || Auth::type() !== 'user') {
            Application::$app->response->redirect('/auth/signin');
        }
    }

    public function index()
    {
        Application::$app->router->title = 'Support Tickets';
        $tickets = SupportTicket::getAll([
            'user_type' => 'user',
            'user_id' => Auth::user()->id
        ]);

        return $this->render('me/support/index', [
            'tickets' => $tickets
        ]);
    }

    public function create(Request $request)
    {
        $ticket = new SupportTicket();
        
        if ($request->isPost()) {
            $ticket->loadData($request->getBody());
            $ticket->user_type = 'user';
            $ticket->user_id = Auth::user()->id;
            $ticket->status = 'open';
            
            if ($ticket->validate() && $ticket->save()) {
                // Handle attachments
                if (isset($_FILES['attachments'])) {
                    $this->handleAttachments($ticket->id, $_FILES['attachments']);
                }

                Application::$app->session->setFlash('success', 'Ticket created successfully. We will get back to you soon.');
                return Application::$app->response->redirect('/me/support');
            }
        }

        Application::$app->router->title = 'Create Support Ticket';
        return $this->render('me/support/create', [
            'model' => $ticket
        ]);
    }

    public function view(Request $request)
    {
        $uuid = $request->getParam(0);
        $ticket = SupportTicket::findOne(['uuid' => $uuid, 'user_type' => 'user', 'user_id' => Auth::user()->id]);
        
        if (!$ticket) {
            Application::$app->session->setFlash('error', 'Ticket not found.');
            return Application::$app->response->redirect('/me/support');
        }

        Application::$app->router->title = 'Ticket: ' . $ticket->subject;
        return $this->render('me/support/view', [
            'ticket' => $ticket,
            'messages' => $ticket->getMessages()
        ]);
    }

    public function reply(Request $request)
    {
        $uuid = $request->getParam(0);
        $ticket = SupportTicket::findOne(['uuid' => $uuid, 'user_type' => 'user', 'user_id' => Auth::user()->id]);
        
        if (!$ticket) {
            return Application::$app->response->json(['error' => 'Ticket not found'], 404);
        }

        if ($request->isPost()) {
            $message = new TicketMessage();
            $message->loadData($request->getBody());
            $message->ticket_id = $ticket->id;
            $message->sender_type = 'user';
            $message->sender_id = Auth::user()->id;
            
            if ($message->validate() && $message->save()) {
                // Reopen ticket if it was closed/resolved? Or just keep same status.
                if ($ticket->status === 'closed' || $ticket->status === 'resolved') {
                    $ticket->status = 'in_progress';
                    $ticket->save();
                }

                Application::$app->session->setFlash('success', 'Reply sent.');
                return Application::$app->response->redirect('/me/support/' . $uuid);
            }
        }

        return Application::$app->response->redirect('/me/support/' . $uuid);
    }

    private function handleAttachments($ticketId, $files)
    {
        $uploadDir = Application::$ROOT_DIR . '/public/uploads/support/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        foreach ($files['name'] as $key => $name) {
            if ($files['error'][$key] === UPLOAD_ERR_OK) {
                $single = [
                    'name'     => $files['name'][$key],
                    'type'     => $files['type'][$key] ?? '',
                    'tmp_name' => $files['tmp_name'][$key],
                    'error'    => $files['error'][$key],
                    'size'     => $files['size'][$key] ?? 0,
                ];
                $safeName = store_upload($single, 'support', ['image/jpeg', 'image/png', 'image/webp', 'application/pdf']);
                if ($safeName) {
                    $attachment = new TicketAttachment();
                    $attachment->ticket_id = $ticketId;
                    $attachment->file_path = '/uploads/support/' . $safeName;
                    $attachment->save();
                }
            }
        }
    }
}
