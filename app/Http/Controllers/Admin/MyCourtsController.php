<?php



namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DashboardList;
use Illuminate\Http\Request;
use App\Models\Court;
use App\Models\Sports;
use Illuminate\Support\Facades\Storage;


class MyCourtsController extends Controller
{

    public function index(Request $request)
    {
        $adminId = auth('admin')->id();
        $search = DashboardList::search($request);
        $statuses = DashboardList::labels(DashboardList::COURT_STATUSES);
        $status = DashboardList::choice($request, 'status', DashboardList::COURT_STATUSES);
        $sportId = DashboardList::id($request, 'sport_id');

        $ownerCourts = Court::where('admin_id', $adminId);
        $sportOptions = Sports::whereIn('id', (clone $ownerCourts)->select('sport_id'))->orderBy('name')->pluck('name', 'id');
        $courts = $ownerCourts->with('sports')
            ->when($search, fn ($query) => $query->whereAny(['name', 'address'], 'like', $search))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($sportId, fn ($query) => $query->where('sport_id', $sportId))
            ->latest('id')->paginate(DashboardList::PER_PAGE)->withQueryString();

        return view('admins.courts.index', compact('courts', 'statuses', 'sportOptions'));
    }

    public function create()
    {

        $sports = Sports::all();

        return view('admins.courts.create', compact('sports'));
    }

    public function show(string $id)
    {
        $court = Court::where('admin_id', auth('admin')->id())->with(['admin', 'sports'])->findOrFail($id);
        $courtPhoto = $this->photoUrl($court);

        return view('admins.courts.show', compact('court', 'courtPhoto'));
    }

    public function photo(string $id)
    {
        $court = Court::where('admin_id', auth('admin')->id())->findOrFail($id);
        $path = $court->uploadedPhotoPath();
        abort_if($path === null, 404);

        return Storage::disk('public')->response($path, headers: ['X-Content-Type-Options' => 'nosniff']);
    }

    private function photoUrl(Court $court): ?string
    {
        return $court->bundledPhotoUrl()
            ?? ($court->uploadedPhotoPath() !== null ? route('admin.courts.photo', $court) : null);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sport_id' => 'required|exists:sports,id',
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'opening_time' => 'required',
            'closing_time' => 'required|after:opening_time',
            'min_booking_minutes' => 'required|integer|min:30',
            'weekday_price' => 'required|numeric|min:0',
            'weekend_price' => 'required|numeric|min:0',
            'evening_price' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        // Upload Court Image
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('courts', 'public');
            $validated['image'] = $imagePath;
        }

        // Assign Court to the current Admin
        $validated['admin_id'] = auth('admin')->id();

        // New courts must wait for Super Admin approval
        $validated['status'] = 'pending';

        Court::create($validated);

        return redirect()
            ->route('admin.courts.index')
            ->with('success', __('Court submitted successfully and is awaiting approval.'));
    }

    public function edit($id)
    {
        $court = Court::where('admin_id', auth('admin')->id())
            ->findOrFail($id);

        $sports = Sports::all();

        $courtPhoto = $this->photoUrl($court);

        return view('admins.courts.edit', compact('court', 'sports', 'courtPhoto'));
    }

    public function update(Request $request, $id)
    {
        $court = Court::where('admin_id', auth('admin')->id())
            ->findOrFail($id);

        $validated = $request->validate([
            'sport_id' => 'required|exists:sports,id',
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'opening_time' => 'required',
            'closing_time' => 'required|after:opening_time',
            'min_booking_minutes' => 'required|integer|min:30',
            'weekday_price' => 'required|numeric|min:0',
            'weekend_price' => 'required|numeric|min:0',
            'evening_price' => 'required|numeric|min:0',
            'deposit_amount' => 'required|numeric|min:0',
            'latitude' => 'nullable|required_with:longitude|numeric|between:-90,90',
            'longitude' => 'nullable|required_with:latitude|numeric|between:-180,180',
        ]);

        // Replace Court Image if a new one was uploaded
        if ($request->hasFile('image')) {

            // Upload the new image
            $imagePath = $request->file('image')->store('courts', 'public');

            // Delete the old image if it belongs to uploaded courts
            if ($court->image && str_starts_with($court->image, 'courts/')) {
                Storage::disk('public')->delete($court->image);
            }

            // Save the new image path
            $validated['image'] = $imagePath;
        }

        // Any edit requires approval again
        // $validated['status'] = 'pending';

        $court->update($validated);

        return redirect()
            ->route('admin.courts.index')
            ->with('success', __('Court updated successfully.'));
    }

    public function destroy($id)
    {
        $court = Court::where('admin_id', auth('admin')->id())
            ->findOrFail($id);

        // Prevent deletion if the court has bookings
        if ($court->bookings()->exists()) {
            return redirect()
                ->route('admin.courts.index')
                ->with('error', __('This court cannot be deleted because it has reservations.'));
        }

        // Delete Court Image
        if ($court->image && str_starts_with($court->image, 'courts/')) {
            Storage::disk('public')->delete($court->image);
        }

        $court->delete();

        return redirect()
            ->route('admin.courts.index')
            ->with('success', __('Court deleted successfully.'));
    }
}
