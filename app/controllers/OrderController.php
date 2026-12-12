<?php

namespace App\Controllers;

use App\Services\OrderService;

class OrderController extends Controller
{
    public function index()
    {
        return response()->render('order.index', $this->orders()->formOptions());
    }

    public function store()
    {
        $selection = $this->selection();

        if (is_string($selection)) {
            return response()->render('order.index', [
                ...$this->orders()->formOptions(),
                'error' => $selection,
            ], 422);
        }

        $this->orders()->create($this->userId(), ...$selection);

        return response()->redirect('/order/show');
    }

    public function show()
    {
        return response()->render('order.show', [
            'orders' => $this->orders()->forUser($this->userId()),
        ]);
    }

    public function edit($id)
    {
        $order = $this->orders()->findForUser((int) $id, $this->userId());

        if (!$order) {
            return response()->render('errors.404', [], 404);
        }

        return response()->render('order.edit', [
            ...$this->orders()->formOptions(),
            'order' => $order->load('toppings'),
        ]);
    }

    public function update($id)
    {
        $order = $this->orders()->findForUser((int) $id, $this->userId());

        if (!$order) {
            return response()->render('errors.404', [], 404);
        }

        $selection = $this->selection();

        if (is_string($selection)) {
            return response()->render('order.edit', [
                ...$this->orders()->formOptions(),
                'order' => $order->load('toppings'),
                'error' => $selection,
            ], 422);
        }

        $this->orders()->update($order, ...$selection);

        return response()->redirect('/order/show');
    }

    public function destroy($id)
    {
        $order = $this->orders()->findForUser((int) $id, $this->userId());

        if ($order) {
            $this->orders()->delete($order);
        }

        return response()->redirect('/order/show');
    }

    /**
     * Bread, length and toppings from the submitted form, or an error message.
     */
    private function selection(): array|string
    {
        return $this->orders()->resolveSelection(
            request()->get('bread', false),
            request()->get('length', false),
            request()->get('toppings', false)
        );
    }

    private function orders(): OrderService
    {
        return make(OrderService::class);
    }

    private function userId(): int
    {
        return (int) auth()->id();
    }
}
