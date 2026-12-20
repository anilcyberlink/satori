
<div class="panel">
    <div class="panel-heading">
        <span class="panel-title">Trip Facts</span>
    </div>
    <div class="panel-body">
        <div class="row">
            @foreach($tripFacts as $fact)
                <div class="col-lg-6">
                    <div class="bs-component">
                        <label>
                            {{ $fact->title }}
                        </label>
                        <input type="text" name="trip_facts[{{ $fact->id }}]" class="form-control" placeholder="{{ $fact->caption }}" value="{{ old('trip_facts.' . $fact->id, $tripFactValues[$fact->id] ?? '') }}">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
