<?php

namespace App\Http\Traits;

use Illuminate\Pagination\LengthAwarePaginator;

trait ApiResponse
{
    protected function ok($data, string $message = 'OK', int $code = 200)
    {
        return response()->json(['success' => true, 'data' => $data, 'message' => $message], $code);
    }

    protected function fail(string $message, int $code)
    {
        return response()->json(['success' => false, 'message' => $message], $code);
    }

    protected function paginated(LengthAwarePaginator $p, string $message = 'Liste')
    {
        return response()->json([
            'success' => true,
            'data'    => $p->items(),
            'message' => $message,
            'meta'    => [
                'total'        => $p->total(),
                'current_page' => $p->currentPage(),
                'last_page'    => $p->lastPage(),
                'per_page'     => $p->perPage(),
            ],
        ]);
    }
}
