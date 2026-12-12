<?php

namespace App\Services;

use App\Models\Bread;
use App\Models\Category;
use App\Models\Length;
use App\Models\Order;
use App\Models\Topping;

class OrderService
{
    /**
     * Everything the order form needs to render its options.
     */
    public function formOptions(): array
    {
        return [
            'breads' => Bread::orderBy('id')->get(),
            'lengths' => Length::orderBy('cm')->get(),
            'categories' => Category::with('toppings')->orderBy('id')->get(),
        ];
    }

    /**
     * Orders of a user with their bread, length and toppings, newest first.
     */
    public function forUser(int $userId)
    {
        return Order::with(['bread', 'length', 'toppings'])
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->get();
    }

    /**
     * An order only if it belongs to the given user.
     */
    public function findForUser(int $orderId, int $userId): ?Order
    {
        return Order::where('id', $orderId)->where('user_id', $userId)->first();
    }

    /**
     * Checks that bread and length exist and drops unknown topping ids.
     * Returns [breadId, lengthId, toppingIds] or an error message.
     */
    public function resolveSelection($breadId, $lengthId, $toppingIds): array|string
    {
        if (!Bread::whereKey($breadId)->exists()) {
            return 'Please select a bread.';
        }

        if (!Length::whereKey($lengthId)->exists()) {
            return 'Please select a length.';
        }

        $toppingIds = is_array($toppingIds) ? array_map('intval', $toppingIds) : [];
        $toppingIds = Topping::whereIn('id', $toppingIds)->pluck('id')->all();

        return [(int) $breadId, (int) $lengthId, $toppingIds];
    }

    public function create(int $userId, int $breadId, int $lengthId, array $toppingIds): Order
    {
        return $this->transaction(function () use ($userId, $breadId, $lengthId, $toppingIds) {
            $order = Order::create([
                'user_id' => $userId,
                'bread_id' => $breadId,
                'length_id' => $lengthId,
            ]);

            $order->toppings()->sync($toppingIds);

            return $order;
        });
    }

    public function update(Order $order, int $breadId, int $lengthId, array $toppingIds): void
    {
        $this->transaction(function () use ($order, $breadId, $lengthId, $toppingIds) {
            $order->update(['bread_id' => $breadId, 'length_id' => $lengthId]);
            $order->toppings()->sync($toppingIds);
        });
    }

    public function delete(Order $order): void
    {
        $this->transaction(function () use ($order) {
            $order->toppings()->detach();
            $order->delete();
        });
    }

    /**
     * Removes all orders of a user (used when the account is deleted).
     */
    public function deleteAllForUser(int $userId): void
    {
        $this->transaction(function () use ($userId) {
            foreach (Order::where('user_id', $userId)->get() as $order) {
                $this->delete($order);
            }
        });
    }

    private function transaction(callable $callback)
    {
        return (new Order())->getConnection()->transaction($callback);
    }
}
