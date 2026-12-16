@php
    $types = ['success', 'error', 'info', 'warning'];
@endphp

@if(session()->has('message'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            toastr.options = {
                closeButton: true,
                progressBar: true,
                newestOnTop: true,
                positionClass: "toast-top-right",
                preventDuplicates: true,

                timeOut: 6000,
                extendedTimeOut: 2000,

                showDuration: 300,
                hideDuration: 500,

                showEasing: "swing",
                hideEasing: "linear",

                showMethod: "fadeIn",
                hideMethod: "fadeOut",

                tapToDismiss: true
            };

            @foreach($types as $type)
                @if(session($type) === true && session()->has('message'))
                    toastr.{{ $type }}(@json(session('message')));
                @elseif(session()->has($type) && session($type) !== true)
                    toastr.{{ $type }}(@json(session($type)));
                @endif
            @endforeach

        });

    </script>
@endif
