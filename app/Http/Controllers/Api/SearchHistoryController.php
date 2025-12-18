<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SearchHistory;
use Illuminate\Http\Request;

class SearchHistoryController extends Controller
{

    private function isJsonOrXml($data, $status = 200)
    {
        $acceptHeader = strtolower(request()->header('Accept', ''));
        $formatParam  = strtolower(request()->get('format', ''));

        // Always honor ?format=xml first
        if ($formatParam === 'xml') {
            return $this->convertToXml($data, $status);
        }

        if ($formatParam === 'json') {
            return response()->json($data, $status);
        }

        // Check Accept headers
        if (
            str_contains($acceptHeader, 'application/xml') ||
            str_contains($acceptHeader, 'text/xml') ||
            str_contains($acceptHeader, 'xml')
        ) {
            return $this->convertToXml($data, $status);
        }

        if (
            str_contains($acceptHeader, 'application/json') ||
            str_contains($acceptHeader, 'json')
        ) {
            return response()->json($data, $status);
        }

        // Default JSON
        return response()->json($data, $status);
    }

    private function convertToXml($data, $status = 200)
    {
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><response/>');
        $this->arrayToXml($data, $xml);

        return response($xml->asXML(), $status)
            ->header('Content-Type', 'application/xml');
    }

    private function arrayToXml($data, &$xml)
    {
        foreach ($data as $key => $value) {

            if (is_numeric($key)) {
                $key = "item_" . $key;
            }

            if (is_array($value)) {
                $subnode = $xml->addChild($key);
                $this->arrayToXml($value, $subnode);

            } elseif (is_object($value)) {
                $subnode = $xml->addChild($key);
                $this->arrayToXml((array) $value, $subnode);

            } else {
                $xml->addChild($key, htmlspecialchars((string) $value));
            }
        }
    }

    /* ============================================================
       SEARCH HISTORY CRUD
    ============================================================ */

    // GET /api/search-histories
    public function index()
    {
        $histories = SearchHistory::latest()->get();

        return $this->isJsonOrXml([
            'success' => true,
            'message' => 'Search history fetched successfully',
            'data'    => $histories->toArray()
        ]);
    }

    // POST /api/search-histories
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'     => 'nullable|integer',
            'search_term' => 'required|string|max:255',
            'context'     => 'nullable|string|max:255',
        ]);

        $history = SearchHistory::create($validated);

        return $this->isJsonOrXml([
            'success' => true,
            'message' => 'Search history created successfully',
            'data'    => $history->toArray()
        ], 201);
    }

    // PUT /api/search-histories/{id}
    public function update(Request $request, $id)
    {
        $history = SearchHistory::find($id);

        if (!$history) {
            return $this->isJsonOrXml([
                'success' => false,
                'message' => 'Search history not found'
            ], 404);
        }

        $validated = $request->validate([
            'search_term' => 'sometimes|string|max:255',
            'context'     => 'sometimes|string|max:255',
        ]);

        $history->update($validated);

        return $this->isJsonOrXml([
            'success' => true,
            'message' => 'Search history updated successfully',
            'data'    => $history->toArray()
        ]);
    }

    // DELETE /api/search-histories/{id}
    public function destroy($id)
    {
        $history = SearchHistory::find($id);

        if (!$history) {
            return $this->isJsonOrXml([
                'success' => false,
                'message' => 'Search history not found'
            ], 404);
        }

        $history->delete();

        return $this->isJsonOrXml([
            'success'    => true,
            'message'    => 'Search history deleted successfully',
            'deleted_id' => $id
        ]);
    }
}
