<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Cloudinary\Cloudinary;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    private function cloudinary(): Cloudinary
    {
        return new Cloudinary(env('CLOUDINARY_URL'));
    }

    // Public: GET /api/clients
    public function index()
    {
        $clients = Client::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $clients,
        ]);
    }

    // Admin: GET /api/admin/clients
    public function adminIndex()
    {
        $clients = Client::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $clients,
        ]);
    }

    // Admin: POST /api/admin/clients
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required_without:logo_url|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'logo_url' => 'required_without:logo|nullable|string|max:500',
            'website_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);

        $logoUrl = $validated['logo_url'] ?? '';
        $publicId = null;

        if ($request->hasFile('logo')) {
            $upload = $this->cloudinary()->uploadApi()->upload(
                $request->file('logo')->getRealPath(),
                ['folder' => 'ict_solution/clients']
            );
            $logoUrl = $upload['secure_url'];
            $publicId = $upload['public_id'];
        }

        $client = Client::create([
            'name' => $validated['name'],
            'logo_url' => $logoUrl,
            'logo_public_id' => $publicId,
            'website_url' => $validated['website_url'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Client created successfully.',
            'data' => $client,
        ], 201);
    }

    // Admin: POST/PUT /api/admin/clients/{client}
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'logo_url' => 'nullable|string|max:500',
            'website_url' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);

        if ($request->hasFile('logo')) {
            if ($client->logo_public_id) {
                $this->cloudinary()->uploadApi()->destroy($client->logo_public_id);
            }

            $upload = $this->cloudinary()->uploadApi()->upload(
                $request->file('logo')->getRealPath(),
                ['folder' => 'ict_solution/clients']
            );
            $client->logo_url = $upload['secure_url'];
            $client->logo_public_id = $upload['public_id'];
        } elseif (!empty($validated['logo_url'])) {
            $client->logo_url = $validated['logo_url'];
        }

        $client->fill([
            'name' => $validated['name'] ?? $client->name,
            'website_url' => array_key_exists('website_url', $validated)
                ? $validated['website_url']
                : $client->website_url,
            'sort_order' => $validated['sort_order'] ?? $client->sort_order,
            'is_published' => $request->has('is_published')
                ? $request->boolean('is_published')
                : $client->is_published,
        ]);

        $client->save();

        return response()->json([
            'status' => true,
            'message' => 'Client updated successfully.',
            'data' => $client,
        ]);
    }

    // Admin: PATCH /api/admin/clients/{client}/toggle
    public function togglePublish(Client $client)
    {
        $client->is_published = !$client->is_published;
        $client->save();

        return response()->json([
            'status' => true,
            'data' => $client,
        ]);
    }

    // Admin: DELETE /api/admin/clients/{client}
    public function destroy(Client $client)
    {
        if ($client->logo_public_id) {
            $this->cloudinary()->uploadApi()->destroy($client->logo_public_id);
        }

        $client->delete();

        return response()->json([
            'status' => true,
            'message' => 'Client deleted successfully.',
        ]);
    }
}
