<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}"> --}}
    <title>Document</title>
</head>
<body>
    <div>
        <div class="d-flex justify-content-around">
            <div>
                @if ($paginator->onFirstPage())
                    <span class="disabled">Précédent</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}">Précédent</a>
                @endif
            </div>
            <div>
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="disabled">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>
            <div>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}">Suivant</a>
                @else
                    <span class="disabled">Suivant</span>
                @endif
            </div>
        </div>
    </div>

</body>
</html>

