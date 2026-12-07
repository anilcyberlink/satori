<div class="col-md-12">
    <!-- Input Fields -->
    <div class="panel">
        <div class="panel-heading">
            <span class="panel-title">Information</span>
        </div>
        <div class="panel-body">

            <div class="form-group">
                <label class="col-lg-2 control-label" for="textArea2">Established</label>
                <div class="col-lg-8">
                    <div class="bs-component">
                        <input class="form-control" id="contentEditor3" name="establish"
                            value="{{ $data->establish }}" />
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-lg-2 control-label" for="textArea2">Summits Supported</label>
                <div class="col-lg-8">
                    <div class="bs-component">
                        <input class="form-control" id="contentEditor3" name="support"
                            value="{{ $data->support }}" />
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-lg-2 control-label" for="textArea2">Operated in Himalayas</label>
                <div class="col-lg-8">
                    <div class="bs-component">
                        <input class="form-control" id="contentEditor3" name="experience"
                            value="{{ $data->experience }}" />
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-lg-2 control-label" for="textArea2">Repeat / Referrals</label>
                <div class="col-lg-8">
                    <div class="bs-component">
                        <input class="form-control" id="contentEditor3" name="referals"
                            value="{{ $data->referals }}" />
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-lg-2 control-label" for="textArea2">Countries</label>
                <div class="col-lg-8">
                    <div class="bs-component">
                        <input class="form-control" id="contentEditor3" name="overseas"
                            value="{{ $data->overseas }}" />
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-lg-2 control-label" for="textArea2">Copyright Text</label>
                <div class="col-lg-8">
                    <div class="bs-component">
                        <input class="form-control" id="contentEditor3" name="copyright_text"
                            value="{{ $data->copyright_text }}" />
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="inputStandard" class="col-lg-2 control-label">Footer Brief</label>
                <div class="col-lg-8">
                    <div class="bs-component">
                        <textarea name="footer_brief" id="" class="form-control">{{ $data->footer_brief }}</textarea>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="inputStandard" class="col-lg-2 control-label">Office Hours</label>
                <div class="col-lg-8">
                    <div class="bs-component">
                        <textarea class="form-control my-editor" name="office_hour" rows="3">{{ $data->office_hour }}</textarea>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="inputStandard" class="col-lg-2 control-label">Invitation</label>
                <div class="col-lg-8">
                    <div class="bs-component">
                        <textarea class="form-control my-editor" name="invitation" rows="7">{{ $data->invitation }}</textarea>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
