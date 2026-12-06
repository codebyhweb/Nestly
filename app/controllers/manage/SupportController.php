<?php

namespace app\controllers\manage;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\SupportTicket;
use app\models\TicketMessage;
use app\models\Notification;
use app\models\Admin;

class SupportController extends ManageController
{
    public function index(Request $request)
    {
        Application::$app->router->title = 'Manage Support Tickets';
        $status = $request->getBody()['status'] ?? null;
        $category = $request->getBody()['category'] ?? null;
        
        $where = [];
        if ($status) $where['status'] = $status;
        if ($category) $where['category'] = $category;

        $tickets = SupportTicket::getAll($where);

        return $this->render('manage/support/index', [
            'tickets' => $tickets
        ]);
    }

    public function view(Request $request)
    {
        $uuid = $request->getParam(0);
        $ticket = SupportTicket::findOne(['uuid' => $uuid]);
        
        if (!$ticket) {
            Application::$app->session->setFlash('error', 'Ticket not found.');
            return Application::$app->response->redirect('/manage/support');
        }

        Application::$app->router->title = 'Support Ticket: ' . $ticket->subject;
        return $this->render('manage/support/view', [
            'ticket' => $ticket,
            'messages' => $ticket->getMessages(),
            'admins' => Admin::getAll()
        ]);
    }

    public function reply(Request $request)
    {
        $uuid = $request->getParam(0);
        $ticket = SupportTicket::findOne(['uuid' => $uuid]);
        
        if (!$ticket) {
            return Application::$app->response->redirect('/manage/support');
        }

        if ($request->isPost()) {
            $message = new TicketMessage();
            $message->loadData($request->getBody());
            $message->ticket_id = $ticket->id;
            $message->sender_type = 'admin';
            $message->sender_id = Auth::user()->id;
            
            if ($message->validate() && $message->save()) {
                // Automatically set to in_progress if open
                if ($ticket->status === 'open') {
                    $ticket->status = 'in_progress';
                    $ticket->save();
                }
                
                // Notify User
                Notification::notify($ticket->user_type, $ticket->user_id, 'Support Ticket Update', "Admin replied to your ticket: {$ticket->subject}", 'support', $ticket->id);
                
                Application::$app->session->setFlash('success', 'Reply sent to user.');
            }
        }

        return Application::$app->response->redirect('/manage/support/' . $uuid);
    }

    public function updateStatus(Request $request)
    {
        $uuid = $request->getParam(0);
        $ticket = SupportTicket::findOne(['uuid' => $uuid]);
        
        if (!$ticket) {
            return Application::$app->response->redirect('/manage/support');
        }

        if ($request->isPost()) {
            $status = $request->getBody()['status'] ?? null;
            if ($status) {
                $ticket->status = $status;
                $ticket->save();
                
                // Notify User
                Notification::notify($ticket->user_type, $ticket->user_id, 'Support Ticket Updated', "Your ticket status has been updated to: $status", 'support', $ticket->id);
                
                Application::$app->session->setFlash('success', 'Ticket status updated to ' . $status);
            }
        }

        return Application::$app->response->redirect('/manage/support/' . $uuid);
    }

    public function assign(Request $request)
    {
        $uuid = $request->getParam(0);
        $ticket = SupportTicket::findOne(['uuid' => $uuid]);
        
        if (!$ticket) {
            return Application::$app->response->redirect('/manage/support');
        }

        if ($request->isPost()) {
            $adminId = $request->getBody()['admin_id'] ?? null;
            if ($adminId) {
                $ticket->assigned_admin_id = (int)$adminId;
                if ($ticket->save()) {
                    Application::$app->session->setFlash('success', 'Ticket assigned successfully.');
                }
            }
        }

        return Application::$app->response->redirect('/manage/support/' . $uuid);
    }
}
