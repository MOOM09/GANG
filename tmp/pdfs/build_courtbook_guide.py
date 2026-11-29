from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.pagesizes import letter
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import inch
from reportlab.platypus import (SimpleDocTemplate, Paragraph, Spacer, PageBreak,
                                Table, TableStyle, KeepTogether, Preformatted)
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.pdfbase import pdfmetrics
from reportlab.lib.colors import HexColor
import os

OUT = r"C:\Users\Orange\Desktop\laravel\mmm\output\pdf\CourtBook_Evaluation_Roadmap_and_Code_Walkthrough.pdf"
os.makedirs(os.path.dirname(OUT), exist_ok=True)

NAVY = HexColor('#14253D')
BLUE = HexColor('#176B87')
TEAL = HexColor('#21A6A1')
PALE = HexColor('#EAF4F5')
INK = HexColor('#243244')
MUTED = HexColor('#5B6B7D')
GOLD = HexColor('#F4B942')

font_regular = r'C:\Windows\Fonts\segoeui.ttf'
font_bold = r'C:\Windows\Fonts\segoeuib.ttf'
font_mono = r'C:\Windows\Fonts\consola.ttf'
if os.path.exists(font_regular):
    pdfmetrics.registerFont(TTFont('Segoe', font_regular))
    pdfmetrics.registerFont(TTFont('Segoe-Bold', font_bold))
    pdfmetrics.registerFont(TTFont('Consolas', font_mono))
    FONT, BOLD, MONO = 'Segoe', 'Segoe-Bold', 'Consolas'
else:
    FONT, BOLD, MONO = 'Helvetica', 'Helvetica-Bold', 'Courier'

styles = getSampleStyleSheet()
styles.add(ParagraphStyle(name='CoverTitle', fontName=BOLD, fontSize=28, leading=34,
                          textColor=colors.white, alignment=TA_LEFT, spaceAfter=16))
styles.add(ParagraphStyle(name='CoverSub', fontName=FONT, fontSize=13, leading=20,
                          textColor=HexColor('#D5E7EF'), alignment=TA_LEFT))
styles.add(ParagraphStyle(name='H1x', fontName=BOLD, fontSize=20, leading=26,
                          textColor=NAVY, spaceBefore=8, spaceAfter=10, keepWithNext=True))
styles.add(ParagraphStyle(name='H2x', fontName=BOLD, fontSize=13, leading=17,
                          textColor=BLUE, spaceBefore=10, spaceAfter=5, keepWithNext=True))
styles.add(ParagraphStyle(name='Bodyx', fontName=FONT, fontSize=9.1, leading=13.2,
                          textColor=INK, spaceAfter=6))
styles.add(ParagraphStyle(name='Smallx', fontName=FONT, fontSize=7.7, leading=10,
                          textColor=MUTED, spaceAfter=4))
styles.add(ParagraphStyle(name='Callout', fontName=FONT, fontSize=9.4, leading=13.5,
                          textColor=NAVY, backColor=PALE, borderColor=TEAL,
                          borderWidth=0.7, borderPadding=8, spaceBefore=5, spaceAfter=9))
styles.add(ParagraphStyle(name='TableHead', fontName=BOLD, fontSize=8.1, leading=10,
                          textColor=colors.white))
styles.add(ParagraphStyle(name='TableCell', fontName=FONT, fontSize=7.8, leading=10.2,
                          textColor=INK))
styles.add(ParagraphStyle(name='Codex', fontName=MONO, fontSize=7.2, leading=9.1,
                          textColor=HexColor('#172333'), backColor=HexColor('#EFF4F8'),
                          borderPadding=8, spaceBefore=4, spaceAfter=8))
styles.add(ParagraphStyle(name='Qx', fontName=BOLD, fontSize=9.4, leading=13,
                          textColor=NAVY, spaceBefore=7, spaceAfter=2, keepWithNext=True))

story=[]
def P(text, style='Bodyx'):
    story.append(Paragraph(text, styles[style]))
def H1(text): P(text, 'H1x')
def H2(text): P(text, 'H2x')
def bullets(items):
    for item in items:
        story.append(Paragraph('&bull;&nbsp; '+item, styles['Bodyx']))
def numbered(items):
    for i,item in enumerate(items,1):
        story.append(Paragraph(f'<b>{i}.</b>&nbsp; {item}', styles['Bodyx']))
def callout(text): P(text,'Callout')
def grid(headers, rows, widths=None):
    data=[[Paragraph(h,styles['TableHead']) for h in headers]]
    for row in rows:
        data.append([Paragraph(str(c),styles['TableCell']) for c in row])
    t=Table(data,colWidths=widths,repeatRows=1,hAlign='LEFT')
    t.setStyle(TableStyle([
        ('BACKGROUND',(0,0),(-1,0),NAVY),('TEXTCOLOR',(0,0),(-1,0),colors.white),
        ('GRID',(0,0),(-1,-1),0.35,HexColor('#CBD6E0')),
        ('VALIGN',(0,0),(-1,-1),'TOP'),('LEFTPADDING',(0,0),(-1,-1),6),
        ('RIGHTPADDING',(0,0),(-1,-1),6),('TOPPADDING',(0,0),(-1,-1),5),
        ('BOTTOMPADDING',(0,0),(-1,-1),5),('ROWBACKGROUNDS',(0,1),(-1,-1),[colors.white,HexColor('#F5F8FA')])
    ]))
    story.append(t); story.append(Spacer(1,8))
def code(text):
    story.append(Preformatted(text.strip('\n'),styles['Codex'],maxLineLength=100))
def newpage(): story.append(PageBreak())

# Cover
story.append(Spacer(1,0.65*inch))
cover=Table([[Paragraph('COURTBOOK<br/>EVALUATION GUIDE',styles['CoverTitle'])],
             [Paragraph('Roadmap, feature flow maps, transaction walkthroughs, MVC/CRUD practice, and interview prep',styles['CoverSub'])],
             [Spacer(1,0.28*inch)],
             [Paragraph('Prepared from the current Laravel checkout<br/>Study edition - 22 November 2026',styles['CoverSub'])]],
            colWidths=[6.65*inch])
cover.setStyle(TableStyle([('BACKGROUND',(0,0),(-1,-1),NAVY),('BOX',(0,0),(-1,-1),0,NAVY),
                           ('LEFTPADDING',(0,0),(-1,-1),26),('RIGHTPADDING',(0,0),(-1,-1),26),
                           ('TOPPADDING',(0,0),(-1,-1),22),('BOTTOMPADDING',(0,0),(-1,-1),16)]))
story.append(cover); story.append(Spacer(1,0.35*inch))
P('<b>How to use this tonight:</b> First learn the short explanations and flow maps. Then rehearse the transaction walkthroughs with the code open. Finish by answering the interview questions out loud. Explain intent and trade-offs; do not try to memorize every character.', 'Bodyx')
P('This guide explains the repository as inspected for this document. A source walkthrough is not proof that every external service, migration, queue worker, scheduled task, or production configuration is running.', 'Smallx')
newpage()

H1('1. Your evaluation game plan')
H2('A practical study sequence')
grid(['Study block','What to do','What you should be able to say'],[
('1 - 25 min','Draw MVC and trace the users index.','A route calls a controller, the controller queries a model, then returns a view.'),
('2 - 35 min','Explain group-game creation and its booking relationship.','The admin validates input, locks/checks the court, prices it, and atomically writes booking plus game.'),
('3 - 40 min','Explain a player joining and paying.','A locked game row protects capacity; pivot/payment records start pending; successful deposit confirms participation.'),
('4 - 40 min','Explain waiting-list entry, offer, acceptance, timeout, and SMS.','A request is validated, duplicates are checked, then one eligible person gets a 15-minute offer with notification and SMS log.'),
('5 - 35 min','Explain AI review moderation and super-admin review.','A queued job classifies review text, reports/possibly suspends an owner, and a summary task aggregates safe reviews.'),
('6 - 60 min','Write list/create/update/delete for a simple resource from memory.','You can build route, controller, model/migration, validation, and Blade wiring.'),
('7 - 25 min','Answer interview questions aloud.','Answers are short, accurate, and grounded in a CourtBook example.')
],[0.95*inch,2.65*inch,3.05*inch])
H2('A reliable answer structure')
numbered([
'State what the feature is for.',
'Trace the route and controller action.',
'Name the data/table and relationship involved.',
'State the validation, authorization, transaction, or constraint that protects it.',
'Mention one failure case and what the system does.'
])
callout('<b>Good evaluation language:</b> "The controller validates the request, then the transaction locks the shared record before checking capacity. This makes the check and writes atomic. If an exception occurs, Laravel rolls the transaction back."')
H2('30-second project introduction')
P('"CourtBook is a Laravel 12 and PHP 8.2 court-booking application. It has player, court-owner, and super-admin flows. Laravel routes connect to controllers; Eloquent models represent bookings, courts, games, reviews, payments, and waitlist entries; Blade renders the pages. The group-game feature links a game to a court booking, tracks participants in a pivot table, and uses a waiting list with expiring offers, notification records, SMS attempts, and payment records. Review moderation uses a queued Gemini-backed classifier and gives super-admins reports and court summaries."')
newpage()

H1('2. CourtBook: the things to remember')
grid(['Area','Remember this','Useful source files'],[
('MVC','Route -> controller -> model/query -> view or JSON response. Migrations define schema. Middleware/auth gates access.','routes/web.php; routes/accounts.php'),
('Group games','A game belongs to a court and booking. The owner/admin CRUD is separate from player participation/payment actions.','Admin/GroupGameController.php; GroupGameController.php; GroupGame.php'),
('Participants','game_players is a pivot. pending reserves a spot while payment is due; joined is confirmed participation; cancelled releases it.','GroupGame.php; game_players migration'),
('Capacity','Reserved count includes pending, joined, and attended. The game row is locked before a capacity decision in critical paths.','GroupGameController.php'),
('Waiting list','There are two cases: a full group game and an occupied court slot. They are different workflows and have different acceptance outcomes.','WaitingListController.php; WaitingListOfferService.php'),
('Offers','The first eligible waiting entry gets offered status, notified_at, and a 15-minute expiry. A task expires it and may pass the place on.','WaitingListOfferService.php; ExpireWaitingListOffers.php'),
('SMS','Attempt log is created before provider send. Missing/unverified phone or TextBee failure is logged as failed. Sent means provider accepted the request, not necessarily handset delivery.','WaitingListOfferService.php; TextBeeService.php; SmsLog.php'),
('Payments','Game joining can require deposit first; balance is handled later after game completion. A pending payment does not equal a confirmed player.','GroupGameController.php; Payment.php'),
('AI review','AI checks review text for safe/spam/abusive. Flagged spam/abusive can automatically suspend active owner and inactivate their courts.','ReviewController.php; ModerateReview.php; ReviewModerationService.php'),
('AI summary','Daily command summarizes up to 50 recent safe comments per court and stores counts/summary. It is a different AI operation from moderation.','CourtReviewSummaryService.php; RefreshCourtReviewSummaries.php'),
('Human control','Super-admin page shows reports/summaries and can undo an auto-ban by restoring saved statuses. AI is not proof of a scam or court nonexistence.','SuperAdminReviewController.php; ModerationReport.php'),
],[1.05*inch,3.75*inch,1.85*inch])
H2('Important terms in plain English')
grid(['Term','Plain meaning'],[
('Transaction','A bundle of database writes that all commit together or all roll back.'),
('lockForUpdate','A row lock while the transaction is running; concurrent requests wait before changing/checking the same row.'),
('Pivot table','A table connecting two many-to-many models, with extra attributes like player status or joined time.'),
('Eager loading','Load related models as part of the query to avoid many repeated database queries.'),
('Idempotency','Repeating an action should not create duplicate effects; status checks and unique constraints help.'),
('Queue job','Work performed asynchronously, such as asking an AI provider to classify a review.'),
('Validation','Reject malformed or invalid user input before the business operation proceeds.'),
],[1.3*inch,5.35*inch])
newpage()

H1('3. MVC and CRUD: write it from memory')
H2('The project example: list all users')
P('The existing super-admin page is already close to this exercise: a protected `/super-admin/users` GET route calls `App\\Http\\Controllers\\SuperAdmin\\UserController@index`, that method loads users, then returns `super-admins.users`. The project uses `User::latest()->get()`. For production-sized data, paginate instead.')
code('''// routes/accounts.php - inside the auth:super_admin route group
Route::get('/users', [UserController::class, 'index'])
    ->name('users.index');

// app/Http/Controllers/SuperAdmin/UserController.php
public function index()
{
    $users = User::orderBy('name')->paginate(20);
    return view('super-admins.users', compact('users'));
}

// In the Blade view
@foreach ($users as $user)
    <p>{{ $user->name }} - {{ $user->email }}</p>
@endforeach

{{ $users->links() }}''')
P('<b>Explain it:</b> the route name is for URL generation; the controller queries through the User Eloquent model; `compact` passes a variable named `users` to Blade; `{{ }}` escapes output; pagination limits the result set.')
H2('CRUD route and controller map')
grid(['CRUD','HTTP','Resource route','Controller','Typical work'],[
('Read list','GET','/users','index','Query users and return list view.'),
('Create form','GET','/users/create','create','Return blank form.'),
('Create record','POST','/users','store','Validate, create row, redirect.'),
('Read one','GET','/users/{user}','show','Load and show one row.'),
('Edit form','GET','/users/{user}/edit','edit','Return form with row values.'),
('Update','PUT/PATCH','/users/{user}','update','Validate, update row, redirect.'),
('Delete','DELETE','/users/{user}','destroy','Authorize, delete/soft-delete, redirect.')
],[0.8*inch,0.65*inch,1.35*inch,0.85*inch,3*inch])
code('''// One route declaration creates the standard seven resource routes.
Route::resource('users', UserController::class);

// store() pattern
$data = $request->validate([
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'email', 'unique:users,email'],
    'password' => ['required', 'string', 'min:8'],
]);
$user = User::create($data);
return redirect()->route('users.index');

// update() email rule: ignore the row being edited
'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)]''')
callout('<b>Never expose secrets:</b> Do not display or return password hashes. Keep admin-only CRUD behind authentication and authorization. A route existing does not itself make an action safe.')
H2('A short live-coding checklist')
bullets([
'Clarify which users and whether the response should be HTML or JSON.',
'Find the existing model/table before creating another one.',
'Add a route with appropriate middleware.',
'Write a controller action that validates input and calls the model.',
'Return a Blade view or JSON response.',
'Check empty state, invalid input, unauthorized access, and pagination.',
'If records have relationships, eager-load only what the page needs.'
])
H2('Same MVC pattern, different purpose')
P('These examples use the same three layers each time. The route identifies the action, the controller chooses and validates the query or mutation, the model reads or writes the database, and the response is either a Blade view or JSON. They are study examples; add the correct auth middleware and authorization for the real user role.')
H2('A. GET - list open future games')
code('''// Route
Route::get('/games', [GroupGameController::class, 'index'])
    ->name('games.index');

// Controller
public function index()
{
    $games = GroupGame::with('court')
        ->where('status', 'open')
        ->whereDate('game_date', '>=', today())
        ->orderBy('game_date')
        ->paginate(10);

    return view('pages.games', compact('games'));
}''')
P("Use this when the task is 'show upcoming available group games.' `with('court')` loads court data for display; `paginate(10)` avoids fetching every row.")
H2('B. GET - filter records using query string')
code('''// Example URL: /reviews?court_id=12
public function index(Request $request)
{
    $filters = $request->validate([
        'court_id' => ['nullable', 'integer', 'exists:courts,id'],
    ]);

    $reviews = Review::with(['user', 'court'])
        ->when($filters['court_id'] ?? null,
            fn ($query, $courtId) => $query->where('court_id', $courtId))
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('pages.reviews.index', compact('reviews'));
}''')
P('This matches the project review-list pattern. `when()` adds the filter only if supplied. `withQueryString()` keeps filters when clicking pagination links.')
H2('C. GET - show one model with route model binding')
code('''// Route: /games/{game}
Route::get('/games/{game}', [GroupGameController::class, 'show'])
    ->name('games.show');

// Controller
public function show(GroupGame $game)
{
    $game->load(['court.sports', 'joinedPlayers', 'reservedPlayers']);
    return view('pages.game', compact('game'));
}''')
P('Laravel resolves `{game}` to a GroupGame by its route key. If it does not exist, Laravel returns 404. Authorization is still needed if the record is private.')
H2('D. GET - return JSON instead of a Blade page')
code('''Route::get('/api/users', function () {
    return response()->json(
        User::query()->select('id', 'name', 'email')
            ->orderBy('name')->paginate(20)
    );
});''')
P('The same model query can power an API response. Select only fields the client needs; never serialize password hashes or private data. Real routes need authentication/authorization appropriate to the data.')
H2('E. POST - create one record safely')
code('''public function store(Request $request)
{
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'unique:users,email'],
    ]);

    $user = User::create($data);
    return redirect()->route('users.show', $user)
        ->with('success', 'User created.');
}''')
P('The request data is not written directly. Validation returns the approved fields, `create()` inserts one row, and the redirect avoids resubmitting the form on refresh. The model must allow these fields through `$fillable`.')
H2('F. PATCH - update a selected field')
code('''// Project pattern: super-admin changes a player's status
Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])
    ->name('users.status');

public function updateStatus(Request $request, User $user)
{
    $data = $request->validate([
        'status' => ['required', Rule::in(['active', 'suspended'])],
    ]);

    $user->update(['status' => $data['status']]);
    return back()->with('success', 'Player status updated.');
}''')
P('This updates only one property and uses route model binding. In the actual project, the route is inside the super-admin authenticated group.')
H2('G. GET - query through a relationship')
code('''// Example: show the current player's own game entries
$games = auth()->user()->groupGames()
    ->with('court')
    ->wherePivotIn('status', ['pending', 'joined', 'attended'])
    ->orderBy('game_date')
    ->get();''')
P('A relationship query is scoped to the current user. `wherePivotIn()` filters the pivot table rather than a column on group_games. This is safer than loading everyone’s participation and filtering in PHP.')
H2('H. DELETE - cancel a request rather than erase history')
code('''// Route
Route::delete('/waitlist/{waitingList}', [WaitingListController::class, 'destroy'])
    ->middleware('auth')
    ->name('waitlist.destroy');

// Pattern inside the controller transaction
DB::transaction(function () use ($request, $waitingList) {
    $entry = WaitingList::whereKey($waitingList->id)
        ->lockForUpdate()->firstOrFail();
    abort_unless($entry->user_id === $request->user()->id, 403);
    $entry->update(['status' => 'cancelled']);
});''')
P('For business history, a DELETE endpoint can perform a logical cancellation by changing status instead of physically deleting the row. The real waitlist action also locks the related game/court, checks allowed active states, releases any pending reservation, and advances the next offer after commit.')
H2('Translate a coach prompt into code')
grid(['Prompt says...','Likely design'],[
('"Show me all X"','GET route, index action, Eloquent query, Blade list or JSON.'),
('"Show X by ID"','GET detail route with `{x}`, route model binding, show action.'),
('"Search/filter X"','GET query parameters, validate filters, conditional query, paginated view.'),
('"Add X"','GET create form plus POST store action, validation, insert, redirect.'),
('"Change X"','GET edit form plus PATCH/PUT update, validate, authorize, update.'),
('"Remove/cancel X"','DELETE action, authorize; decide physical delete vs status cancellation.'),
('"Return X to frontend"','JSON response, selected safe fields, pagination, auth rules.')
],[2.2*inch,4.45*inch])
newpage()

H1('4. Group-game flow map')
P('<b>Owner creates game:</b> owner opens admin create form -> posts to admin resource store route -> controller validates -> transaction locks court -> ownership/approval/schedule checks -> pricing service calculates total/deposit -> booking is created -> linked group_game is created -> redirect to owner game list.')
P('<b>Player joins:</b> authenticated player posts join -> game row is locked -> check future/open/not under active offer/no existing active pivot/capacity -> create or reactivate pivot as pending -> create/find deposit payment -> set 15-minute reservation -> redirect to payment checkout -> payment success marks pivot joined and updates game/booking status.')
P('<b>Player leaves:</b> transaction locks game -> only an eligible future game and joined player can leave -> pivot becomes cancelled -> if the game had been full it becomes open -> after commit, call the waitlist offer service for the freed place.')
P('<b>Offer accepted:</b> waitlist offer is checked and the player is provisionally added as pending; deposit must be paid by the expiry. The spot counts as reserved while payment is pending. Expiry cancels pending reservation and payment, then tries the next waiting player.')
callout('<b>State model to say in the evaluation:</b> pending = temporary reservation awaiting payment; joined = confirmed spot; full = reserved places reached capacity; waiting = queued request; offered = 15-minute offer; accepted = player accepted the offer but may still owe a deposit; expired/cancelled = no longer active.')

H1('5. Admin group-game controller walkthrough')
H2('Create/store transaction - app/Http/Controllers/Admin/GroupGameController.php, lines 47-100')
P('The transaction is at lines 59-95. The validation happens before the transaction; both database inserts happen inside it.')
grid(['Lines','What the code does','Why it matters'],[
('47-48','`store(Request $request, BookingPricingService $pricing)` receives HTTP input and Laravel injects the pricing service.','Separates price rules into a reusable service.'),
('49-57','Validate court ID, title, optional description, future date, time format/order, and player limit.','Bad input is rejected before database changes.'),
('59','Start transaction; capture validated data and pricing service in the closure.','Closure work commits together; exceptions roll it all back.'),
('60','Fetch the court and lock its row. Fail 404 if absent.','Concurrent creations on this court serialize around checks.'),
('61','Abort 403 unless the court belongs to the logged-in admin.','Stops an owner creating a game on someone else’s court.'),
('62','Abort unless court is approved.','Only publish games on usable courts.'),
('63','Run schedule/overlap validation.','Enforces opening hours, duration increments, and no overlapping booking/game.'),
('65','Ask pricing service for total price and deposit.','Keeps pricing consistent with standard booking rules.'),
('66','Divide total court price by max players and round per-player price.','Sets each player’s share.'),
('67-80','Create the group booking: court, no individual user, creating admin, group type, date/time/duration, total/deposit, pending or confirmed status.','The booking blocks that court slot and is the game’s financial reservation.'),
('75-76','Compute duration by parsing start and end on the same date and finding minutes between.','Stores booking duration consistently.'),
('79','Booking is pending if a deposit is due; otherwise confirmed.','Booking state follows its deposit requirement.'),
('82-94','Create the group game, link it to the booking ID, copy court/time, set title/capacity/player share and `open`.','Maintains Booking hasOne GroupGame / GroupGame belongsTo Booking.'),
('95','End transaction.','Both inserts commit, or neither commits.'),
('97-99','Redirect to admin game list with flash success.','Returns user feedback after successful commit.')
],[0.82*inch,3.1*inch,2.75*inch])
callout('<b>Say this clearly:</b> "I lock the court row before overlap checking to reduce race conditions. I create the booking and game inside one transaction so a game cannot be left behind without its booking, or vice versa."')
H2('Edit/update transaction - lines 128-200')
grid(['Lines','Meaning'],[
('130-138','First scope game lookup to current admin; only open games can be edited.'),
('141-149','Validate new court, title, description, date, time, and capacity.'),
('151','Start transaction and capture game, validated values, and pricing service.'),
('152','Lock the game row and reload it fresh, protecting against concurrent changes.'),
('153-155','Reject edit if game is no longer open or has active pending/joined/attended players.'),
('156-159','Lock target court, check owner/approval, then validate schedule while excluding this game and its own booking from overlap checks.'),
('160-161','Recalculate full court price and per-player share using the new schedule/capacity.'),
('163-172','Update game fields.'),
('173-183','Prepare booking fields matching the updated game; duration/price/deposit/status are recomputed.'),
('184-185','If linked booking already exists, update it.'),
('186-194','If no booking link exists, create a group booking and attach its ID to the game. This is a repair path.'),
('195','Commit both game and booking changes atomically.'),
('197-199','Redirect with success message.')
],[0.95*inch,5.7*inch])
H2('Cancel/delete/complete')
bullets([
'`cancel()` scopes the game to its owner, permits only open/full state, then in one transaction locks the game, marks it cancelled, cancels its booking, and cancels active waitlist entries. This closes the whole game flow consistently.',
'`destroy()` blocks deletion if any pivot participation exists; otherwise it deletes game and its owned booking together. Cancellation is safer when history must be preserved.',
'`complete()` marks game and linked booking completed in a transaction. Completion is the condition that allows the later balance payment flow.'
])
newpage()

H1('6. Player group-game transaction, line by line')
H2('Join transaction - GroupGameController.php, lines 42-142')
grid(['Lines','Meaning'],[
('42-44','Join action receives request and bound game; gets authenticated user ID. Route middleware must require login.'),
('46','Begins transaction and states closure returns a Payment; captures game and user ID.'),
('47','Reloads and row-locks game so simultaneous join requests cannot both pass stale capacity.'),
('49-52','Builds game start datetime and rejects closed or already-started games.'),
('54-58','Rejects direct join while a valid waitlist offer is outstanding; the offered person gets a short opportunity.'),
('60-63','Looks up this user/game pivot row, including a previously cancelled row.'),
('65-67','Rejects if that row is already pending, joined, or attended, preventing duplicate active participation.'),
('69-71','Counts reserved pivot rows and rejects if capacity is already reached.'),
('73-77','Prepares pivot values: `pending`, no join timestamp, no payment link yet.'),
('79-88','Reuses a previous pivot by updating it, or attaches a new pivot; then obtains pivot ID for payment relation.'),
('90-91','Calculates deposit and finds/initializes the deposit payment for this participant.'),
('92-103','If not previously successful, fill payment metadata and set it pending. A successful deposit is not overwritten.'),
('105-110','Attach payment ID to pivot and set 15-minute reservation expiry unless already paid.'),
('112-115','For an already-successful payment, mark pivot joined and refresh game plus booking payment state.'),
('116-129','For a zero deposit, mark payment successful and player joined immediately; mark game full if capacity is reached.'),
('131','Return payment from transaction. Returning normally lets transaction commit.'),
('132','Transaction ends; thrown validation/database exception rolls back all transaction changes.'),
('134-138','After commit, if already successful, process any now-available waitlist spot and redirect to game page.'),
('140-141','Otherwise send user to deposit checkout. Pending payment is not yet a confirmed join.')
],[0.82*inch,5.8*inch])
H2('Payment and balance facts')
bullets([
'The checkout verifies that the payment belongs to the current user’s pivot and expected stage.',
'For Stripe, the server retrieves the checkout session and checks its metadata/payment status before changing the local payment row.',
'A successful deposit changes pivot from pending to joined and clears the reservation expiry.',
'The booking is confirmed after successful player deposits cover its deposit amount (with a small rounding tolerance).',
'The remaining balance is calculated from player price minus successful payments and becomes available after the game is completed.',
'Payment provider calls should not be treated as successful merely because a browser returned to a success URL; server-side verification is needed.'
])
H2('Leave transaction - lines 408-440')
grid(['Lines','Meaning'],[
('408-410','Leave action receives game and current player ID.'),
('412','Begin transaction and capture game/user.'),
('413','Lock the game row.'),
('415-418','Reject leave when game is not open/full or has already started.'),
('420-425','Find participant pivot for this user.'),
('427-429','Reject if no pivot or status is not joined; pending payment is handled by cancellation flow.'),
('431','Mark pivot cancelled rather than deleting it, preserving history.'),
('433-435','If game was full, reopen it.'),
('436','Commit transaction.'),
('438','After commit, ask waitlist service to offer the freed game place.'),
('440','Redirect with feedback.')
],[0.82*inch,5.8*inch])
newpage()

H1('7. Waiting-list request transactions')
H2('Group-game waitlist branch - WaitingListController.php, lines 45-83')
grid(['Lines','Meaning'],[
('45-47','The request action detects `group_game_id`, validates that it is an integer and existing game.'),
('48-49','Start transaction; capture request and validated game ID.'),
('50','Reload and lock game to serialize requests/joins for the same game.'),
('51-53','Build start time and reject a game that is not open/full or already started.'),
('54-57','If there is a real spare place and no active offer, reject waitlist enrollment and tell user to join directly.'),
('58-62','Look in pivot table for this user already pending/joined/attended; reject if so.'),
('63-67','Look for active waiting/offered/accepted request by this user for this game; reject duplicate.'),
('68-77','Create waiting entry, copying game court/date/time and setting waiting status.'),
('78','Transaction commits if all checks and insert succeed.'),
('81-83','Return success message; this branch is only for full-game waitlist.')
],[0.82*inch,5.8*inch])
callout('<b>Concurrency note:</b> The code checks for duplicates inside a transaction and locks the group-game row, which serializes requests through this code path. A database uniqueness rule for active-only requests may need a database-specific design; application checks alone are not a universal guarantee if another path does not take the same lock.')
H2('Court-slot waitlist branch - lines 85-134')
grid(['Lines','Meaning'],[
('85-91','Validate court, date, start and end; derive datetimes and duration; reject past slots, less than 60 minutes, or non-30-minute increments.'),
('93','Start transaction; capture request, validated fields, duration.'),
('94','Reload and lock court row.'),
('95-99','Require approved court, min duration, and opening-hours bounds.'),
('100-105','Search overlapping pending/confirmed bookings using interval overlap test: existing start < requested end AND existing end > requested start.'),
('106-108','Reject if the requested slot is actually free; user should book directly.'),
('109-116','Reject if this user already has an active overlapping booking at this court/time.'),
('117-124','Reject duplicate active waitlist request for same user/court/date and overlapping interval.'),
('125','Create the waiting entry with current user and waiting status.'),
('126','Commit. Any validation exception rolls back.'),
('128','Redirect with success feedback.')
],[0.82*inch,5.8*inch])
H2('Why there are two waitlists')
P('Court-slot waitlist is for an occupied booking time; when that booking is cancelled, first eligible users can be offered the now-free court time and accepting creates an individual booking. Group-game waitlist is for a full player capacity; after a player leaves or a pending reservation expires, a user can be offered a player spot, then must accept and pay the group-game deposit.')
newpage()

H1('8. Offer, accept, expire, and SMS sequence')
H2('Offer a group-game spot - WaitingListOfferService.php, lines 89-140')
grid(['Lines','Meaning'],[
('89-92','Start method/transaction; lock game row.'),
('93-94','Ignore cancelled/completed games.'),
('95-98','Count pending/joined/attended reserved players; if full, set full and stop.'),
('99','Set game open because a place exists.'),
('101-105','Do not offer another spot while an unexpired offered/accepted request exists.'),
('107-116','Find oldest waiting player, excluding anyone already active in game_players; lock candidate row.'),
('117','Stop if no eligible candidate.'),
('119-123','Mark candidate offered; set notified timestamp and 15-minute deadline.'),
('124-125','Return candidate ID and commit state change.'),
('127-129','Reload candidate with user/court/game; stop if it is no longer an active offer.'),
('131-138','Create in-app database notification; catch/log notification errors so provider error does not undo offer.'),
('139','Attempt SMS and record it.')
],[0.82*inch,5.8*inch])
H2('SMS send/log - lines 142-198')
numbered([
'Read the user and phone from the waiting-list relationship.',
'Build a message that differs for group game versus court slot; group-game text points the user to waitlist page to accept and pay deposit.',
'Create SmsLog first with pending status, phone, message type, and optional waiting-list link.',
'If user/phone/verified-phone is missing, set failed with a skip explanation and stop.',
'Normalize phone number, update log, then call TextBee service.',
'On provider response, set sent, store provider message ID and sent timestamp.',
'On exception, set failed, keep message/error context, and write warning to application log.'
])
callout('<b>Use precise wording:</b> Current code records a send attempt and the provider response. `sent` means the API request succeeded/was accepted; it does not prove the handset received or read the SMS unless delivery receipts are wired in.')
H2('Accepting a group-game offer')
bullets([
'The accept route is authenticated. The controller delegates to `acceptGameOffer()` when `group_game_id` exists.',
'The transaction locks the game and waiting-list entry, checks ownership and the 15-minute expiry, confirms the game is still future/open and has capacity, then checks participant duplication.',
'It creates or reuses a pending game_players row and attaches a deposit Payment record.',
'The waiting entry becomes accepted; expiry remains active while deposit is pending.',
'A pending deposit redirects to game payment checkout. A free/successful payment confirms the player and clears reservation expiry.',
'The court-slot accept branch instead creates a regular individual Booking after checking the slot is still free; it then redirects to normal booking deposit payment.'
])
H2('Expiration - ExpireWaitingListOffers command')
bullets([
'The scheduler runs `waiting-list:expire-offers` every minute.',
'Expired pending game-player reservations are locked and marked cancelled; pending deposit payment becomes failed; the accepted waitlist offer becomes expired.',
'A released group-game spot is offered to the next candidate after the transaction commits.',
'Expired offered/accepted waitlist requests are updated and processing advances to the next game/court candidate.',
'The scheduler itself must be running in the deployment for automatic expiry to happen.'
])
newpage()

H1('9. Super-admin review AI: explain it accurately')
H2('Review submission to report')
numbered([
'`ReviewController::store` validates booking ID, rating 1-5, and optional comment max 2000 characters.',
'`reviewableBooking()` requires the booking belongs to the logged-in user and is completed.',
'The controller rejects another review for the same booking, then creates the review with `ai_decision = pending`.',
'If there is a comment, it dispatches `ModerateReview` job. Queue configuration/worker must be available for asynchronous processing.',
'`ReviewModerationService::analyze` sends the text to Gemini and requests JSON classification: safe, spam, or abusive.',
'Malformed or failed AI response returns pending and is logged. The job retries/release behavior is bounded by its attempts logic.',
'`ModerateReview::handle` transaction locks review, confirms comment did not change, then stores decision/reason/check time.',
'Only spam or abusive decisions trigger a moderation report/account branch. If an owner is active, current code saves prior owner/court statuses, suspends owner and sets their courts inactive, then records auto_banned report.',
'The super-admin route `/super-admin/flagged-reviews` lists reports and court summaries. Super-admin can post unban action.',
'Unban transaction locks the owner, finds an unresolved auto_banned report, restores recorded statuses, and inserts an unbanned resolution report.'
])
H2('What the AI summary does')
bullets([
'A scheduled command `reviews:refresh-summaries` runs daily at 03:00.',
'For each court with reviews, the summary service counts all/safe/spam/abusive reviews and calculates average rating from safe reviews.',
'Only comments already classified safe are sent for summarization, up to the 50 most recent.',
'Gemini returns summary/top complaints/top praises in JSON, stored via updateOrCreate by court ID.',
'If no safe comments exist, a summary row still records counts and a no-unflagged-reviews message.',
'The scheduler plus queue worker are operational dependencies; code presence alone does not run them.'
])
H2('Important limits to mention if asked')
callout('<b>Be honest about risk:</b> The moderation prompt labels spam if content is fake/promotional/scam/off-platform/irrelevant, and abusive for threats/harassment. It does not have a dedicated verified-fact check for "the court does not exist" or "the owner scammed me." The job currently auto-suspends an active owner for AI `spam` or `abusive`; it is not waiting for a super-admin approval first. Describe this as a risk/limitation, not as a proven scam detector. The super-admin can review the report and unban, but the initial action is automatic.')
P('A strong answer: "The AI output is a classifier and summary signal. It can be wrong, so the report stores the review, reason, and prior owner/court states for audit and restoration. In this implementation the ban is automatic for spam/abusive, which is a product risk; a safer production design would use a review/appeal threshold or super-admin confirmation for severe account actions."')
newpage()

H1('10. 20 junior full-stack interview questions')
questions=[
('1. What is MVC?','Model represents data and relationships; View renders UI; Controller handles a request and coordinates work. Example: users route -> UserController -> User model -> Blade view.'),
('2. GET vs POST?','GET retrieves data and should not mutate state. POST submits data or triggers creation/action.'),
('3. PUT vs PATCH vs DELETE?','PUT replaces, PATCH partially updates, DELETE removes a resource.'),
('4. What is a migration?','A version-controlled description of database schema changes; it can be applied and rolled back.'),
('5. Primary key vs foreign key?','Primary key uniquely identifies a row; foreign key references another table and enforces a relationship.'),
('6. Explain one-to-many and many-to-many.','One court has many bookings; many users join many games through a pivot table.'),
('7. What does Eloquent do?','ORM maps database rows to PHP models and provides relationships and query APIs.'),
('8. Why validate on server?','Client checks can be bypassed. Server validation protects data and business rules.'),
('9. What is mass assignment?','Filling multiple model attributes from an array; `$fillable` allow-lists writable fields.'),
('10. Why use transactions?','Related writes either all commit or all roll back. Booking + game must not get out of sync.'),
('11. How prevent duplicate participation?','Check active state, serialize with lock where appropriate, and enforce unique DB key on game/user pair.'),
('12. What is an index?','A structure that speeds selected queries, costing storage and potentially write performance.'),
('13. Authentication vs authorization?','Authentication verifies identity; authorization decides what that identity can do.'),
('14. What is middleware?','Request pipeline checks such as auth, role, throttling, or CSRF before controller action.'),
('15. What is REST?','Resource-based HTTP interface using predictable URLs and methods/status codes.'),
('16. Client vs server validation?','Client validation gives fast feedback; server validation is authoritative.'),
('17. What is XSS?','Injected script running in a user browser; escape output and avoid trusting raw HTML.'),
('18. What is SQL injection?','Untrusted input changes SQL meaning; use bound/parameterized Eloquent/query builder queries.'),
('19. How debug a 500?','Reproduce, inspect stack trace and logs, isolate recent change, check config/database, then verify fix.'),
('20. How collaborate with Git?','Use branches and small commits, fetch shared updates, rebase/merge, resolve conflicts, inspect diff, push.')]
for q,a in questions:
    P(q,'Qx'); P(a)
H2('Three answers you should be ready to give in detail')
bullets([
'Why does joining a full game need a transaction and lock? It prevents concurrent requests from seeing the same stale empty spot and overbooking it.',
'How does the system record a failed SMS? It creates pending SmsLog, attempts provider send only with verified phone/config, catches exception, marks failed, and logs context.',
'What is the AI moderation risk? It classifies text, not verified reality; automatic suspension can create false positives, so auditability and an appeal/human review path matter.'
])
newpage()

H1('11. Final cheat sheet and confidence plan')
H2('Memorize these 12 points')
numbered([
'Request flow: route -> controller -> model/service -> view/JSON.',
'Admin group game creation writes a booking and game in one transaction.',
'Game booking_id is the relationship; one booking should map to at most one group game.',
'game_players is the participant pivot; pending reserves, joined confirms.',
'Lock shared rows before making concurrent capacity decisions.',
'A transaction rolls database writes back on exception; it does not roll back external SMS/API calls.',
'Group-game waitlist and court-slot waitlist are separate paths.',
'Waitlist offer window is 15 minutes; acceptance/deposit and expiry determine who gets the spot.',
'SMS log captures attempt and provider response; sent is not guaranteed device delivery.',
'AI moderation has safe/spam/abusive classes; current auto-ban is triggered by spam/abusive.',
'AI summary is scheduled and summarizes only safe reviews; it is separate from moderation.',
'When uncertain, explain what the code does and name what you would verify instead of guessing.'
])
H2('A safe way to handle a question you do not know')
P('"I have not verified that part yet. From the code I can see ____. I would check the route/controller/service and the relevant database constraint, then test the success path and failure/concurrent path. My current assumption is ____." This sounds more professional than inventing an answer.')
H2('Evaluation rehearsal')
bullets([
'Explain MVC using the users index.',
'Draw the group-game create flow and name the two rows created.',
'Talk through one join transaction without reading the screen.',
'Explain why a duplicate waitlist request is rejected.',
'Tell the difference between offered and accepted.',
'Explain how the SMS log changes from pending to sent or failed.',
'Describe AI summary vs AI moderation and one limitation.',
'Write a minimal list action, route, and Blade loop from memory.'
])
callout('<b>Last reminder:</b> Your goal is not to claim perfection. Show that you can trace data, protect invariants, explain failures, and reason about trade-offs. Those are exactly the habits a senior developer is looking for in a junior teammate.')

def footer(canvas, doc):
    canvas.saveState()
    w,h=letter
    if doc.page>1:
        canvas.setStrokeColor(HexColor('#D7E0E8')); canvas.line(0.72*inch,0.62*inch,w-0.72*inch,0.62*inch)
        canvas.setFont(FONT,7.5); canvas.setFillColor(MUTED)
        canvas.drawString(0.75*inch,0.42*inch,'COURTBOOK EVALUATION GUIDE')
        canvas.drawRightString(w-0.75*inch,0.42*inch,f'{doc.page}')
    canvas.restoreState()

doc=SimpleDocTemplate(OUT,pagesize=letter,rightMargin=0.72*inch,leftMargin=0.72*inch,
                      topMargin=0.68*inch,bottomMargin=0.78*inch,
                      title='CourtBook Evaluation Roadmap and Code Walkthrough',
                      author='CourtBook study guide')
doc.build(story,onFirstPage=footer,onLaterPages=footer)
print(OUT)
