<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use App\Services\BalanceService;
use Exception;


class BalanceController extends Controller
{
    protected BalanceService $balanceService;

    public function __construct(BalanceService $balanceService)
    {
        $this->balanceService = $balanceService;
    }

    public function getBalance(Request $request)
    {
        $user = $request->user();
        $balance = $this->balanceService->getBalance($user);

        return response()->json([
            'success' => true,
            'data' => [
                'balance' => $balance,
            ]
        ], Response::HTTP_OK);
    }

    public function createTransaction(TransactionRequest $request)
    {
        $request->validated();

        try {
            $transaction = $this->balanceService->processTransaction(
                $request->user(),
                $request->type,
                $request->amount,
                $request->description
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'transaction' => [
                        'id' => $transaction->id,
                        'type' => $transaction->type,
                        'amount' => $transaction->amount,
                        'balance_before' => $transaction->balance_before,
                        'balance_after' => $transaction->balance_after,
                        'description' => $transaction->description,
                        'reference' => $transaction->reference,
                        'created_at' => $transaction->created_at->toISOString(),
                    ]
                ]
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    public function getTransactionHistory(Request $request)
    {
        $request->validate([
            'limit' => 'nullable|integer|min:1|max:100',
        ], [
            'limit.integer' => 'The number of records must be a valid integer.',
            'limit.min' => 'You must request at least 1 record.',
            'limit.max' => 'You cannot request more than 100 records at a time.',
        ]);


        $limit = $request->input('limit', 50);
        $transactions = $this->balanceService->getTransactionHistory($request->user(), $limit);

        return response()->json([
            'success' => true,
            'data' => [
                'transactions' => $transactions,
                'count' => count($transactions),
            ]
        ], Response::HTTP_OK);
    }
}
