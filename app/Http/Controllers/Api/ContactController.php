<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Support\OrganizationContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * List contacts (with search by phone/name).
     * GET /api/contacts?phone=+7999...&search=Мария
     */
    public function index(Request $request): JsonResponse
    {
        $orgId = $this->getOrganizationId($request);

        $query = Contact::where('organization_id', $orgId);

        if ($phone = $request->query('phone')) {
            $digits = preg_replace('/\D/', '', $phone);
            $query->where(function ($q) use ($digits) {
                $q->where('phone', 'LIKE', '%' . substr($digits, -10))
                    ->orWhere('additional_phone', 'LIKE', '%' . substr($digits, -10));
            });
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $contacts = $query
            ->withCount(['leads', 'children'])
            ->orderBy('updated_at', 'desc')
            ->paginate($request->query('per_page', 25));

        return response()->json($contacts);
    }

    /**
     * Show a single contact with relations.
     * GET /api/contacts/{id}
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $orgId = $this->getOrganizationId($request);

        $contact = Contact::where('organization_id', $orgId)
            ->with(['leads:id,contact_id,status,parent_name,created_at', 'children:id,contact_id,first_name,last_name'])
            ->withCount(['leads', 'children'])
            ->findOrFail($id);

        return response()->json($contact);
    }

    /**
     * Create a new contact.
     * POST /api/contacts
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'additional_phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:1000',
            'metadata' => 'nullable|array',
        ]);

        $orgId = $this->getOrganizationId($request);
        $validated['organization_id'] = $orgId;

        $contact = Contact::create($validated);

        return response()->json($contact, 201);
    }

    /**
     * Update a contact.
     * PUT /api/contacts/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $orgId = $this->getOrganizationId($request);
        $contact = Contact::where('organization_id', $orgId)->findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'additional_phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:1000',
            'metadata' => 'nullable|array',
        ]);

        $contact->update($validated);

        return response()->json($contact);
    }

    /**
     * Delete a contact.
     * DELETE /api/contacts/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $orgId = $this->getOrganizationId($request);
        $contact = Contact::where('organization_id', $orgId)->findOrFail($id);

        $contact->delete();

        return response()->json(['message' => 'Контакт удалён'], 200);
    }

    /**
     * Get leads for a contact.
     * GET /api/contacts/{id}/leads
     */
    public function leads(Request $request, int $id): JsonResponse
    {
        $orgId = $this->getOrganizationId($request);
        $contact = Contact::where('organization_id', $orgId)->findOrFail($id);

        $leads = $contact->leads()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($leads);
    }

    /**
     * Get organization ID from authenticated user.
     */
    private function getOrganizationId(Request $request): int
    {
        return $request->user()->organization_id ?? 1;
    }
}
