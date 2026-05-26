<div class="mb-3">

    <label>Wedding Title</label>

    <input
        type="text"
        name="title"
        class="form-control"
        value="{{ old('title',
            $invitation->title ?? '') }}"
    >

</div>

<div class="row">

    <div class="col-md-6">

        <div class="mb-3">

            <label>Groom Name</label>

            <input
                type="text"
                name="groom_name"
                class="form-control"
                value="{{ old('groom_name',
                    $invitation->groom_name ?? '') }}"
            >

        </div>

    </div>

    <div class="col-md-6">

        <div class="mb-3">

            <label>Bride Name</label>

            <input
                type="text"
                name="bride_name"
                class="form-control"
                value="{{ old('bride_name',
                    $invitation->bride_name ?? '') }}"
            >

        </div>

    </div>

</div>

<div class="mb-3">

    <label>Event Date</label>

    <input
        type="date"
        name="event_date"
        class="form-control"
        value="{{ old('event_date',
            $invitation->event_date ?? '') }}"
    >

</div>

<div class="mb-3">

    <label>Venue</label>

    <input
        type="text"
        name="venue"
        class="form-control"
        value="{{ old('venue',
            $invitation->venue ?? '') }}"
    >

</div>

<div class="mb-3">

    <label>Story</label>

    <textarea
        name="story"
        class="form-control"
        rows="5"
    >{{ old('story',
        $invitation->story ?? '') }}</textarea>

</div>

<div class="mb-3">

    <label>Theme</label>

    <select
        name="theme"
        class="form-control"
    >

        <option value="classic">
            Classic
        </option>

        <option value="floral">
            Floral
        </option>

    </select>

</div>

<div class="mb-3">

    <label>Primary Color</label>

    <input
        type="color"
        name="primary_color"
        class="form-control form-control-color"
        value="{{ old(
            'primary_color',
            $invitation->primary_color
            ?? '#d63384'
        ) }}"
    >

</div>
<div class="mb-3">

    <label>Background Music</label>

    <input
        type="file"
        name="music"
        class="form-control"
    >

</div>

<div class="mb-3">

    <label>Cover Image</label>

    <input
        type="file"
        name="cover_image"
        class="form-control"
    >

</div>