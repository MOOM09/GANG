<form action="{{ route('admin.group-games.store') }}" method="POST" class="group-game-create-form">
    @csrf

    <div class="form-group">
        <label for="game_court_id" class="form-label">{{ __('Select Court') }}</label>
        <select name="court_id" id="game_court_id" class="form-control" required>
            <option value="">{{ __('Choose your court') }}</option>
            @foreach ($courts as $court)
                <option value="{{ $court->id }}" @selected(old('court_id') == $court->id)>{{ $court->name }} - {{ $court->address }}</option>
            @endforeach
        </select>
        @error('court_id')<span class="form-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="game_title" class="form-label">{{ __('Game Title') }}</label>
        <input type="text" name="title" id="game_title" class="form-control" maxlength="255" placeholder="{{ __('e.g. Football 5 vs 5') }}" value="{{ old('title') }}" required>
        @error('title')<span class="form-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="game_description" class="form-label">{{ __('Description') }}</label>
        <textarea name="description" id="game_description" class="form-control" rows="3" placeholder="{{ __('Describe your group game...') }}">{{ old('description') }}</textarea>
        @error('description')<span class="form-error">{{ $message }}</span>@enderror
    </div>

    <div class="group-game-form-row">
        <div class="form-group">
            <label for="game_date" class="form-label">{{ __('Game Date') }}</label>
            <input type="date" name="game_date" id="game_date" class="form-control" value="{{ old('game_date') }}" min="{{ date('Y-m-d') }}" required>
            @error('game_date')<span class="form-error">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="game_start_time" class="form-label">{{ __('Start Time') }}</label>
            <input type="time" name="start_time" id="game_start_time" class="form-control" value="{{ old('start_time') }}" required>
            @error('start_time')<span class="form-error">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="game_end_time" class="form-label">{{ __('End Time') }}</label>
            <input type="time" name="end_time" id="game_end_time" class="form-control" value="{{ old('end_time') }}" required>
            @error('end_time')<span class="form-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <p class="muted">{{ __('The court price is divided evenly among the maximum number of players.') }}</p>
    <div class="group-game-form-row">
        <div class="form-group">
            <label for="game_max_players" class="form-label">{{ __('Maximum Players') }}</label>
            <input type="number" name="max_players" id="game_max_players" class="form-control" min="2" value="{{ old('max_players', 10) }}" required>
            @error('max_players')<span class="form-error">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="game_gender_restriction" class="form-label">{{ __('Who can join?') }}</label>
            <select name="gender_restriction" id="game_gender_restriction" class="form-control" required>
                <option value="all" @selected(old('gender_restriction', 'all') === 'all')>{{ __('Everyone') }}</option>
                <option value="female" @selected(old('gender_restriction') === 'female')>{{ __('Female players only') }}</option>
            </select>
            @error('gender_restriction')<span class="form-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="group-game-form-actions">
        <button type="button" class="admin-button admin-button-outline" data-close-game-dialog>{{ __('Cancel') }}</button>
        <button type="submit" class="admin-button">{{ __('Create Group Game') }}</button>
    </div>
</form>
