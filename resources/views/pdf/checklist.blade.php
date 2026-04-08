<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $checklist->title }} — Report</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }
        h1 {
            font-size: 20px;
            margin-bottom: 4px;
        }
        h2 {
            font-size: 16px;
            margin-top: 20px;
            margin-bottom: 8px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 4px;
        }
        h3 {
            font-size: 14px;
            margin-top: 12px;
            margin-bottom: 4px;
        }
        .meta {
            color: #666;
            font-size: 11px;
            margin-bottom: 16px;
        }
        .item {
            margin-bottom: 14px;
            padding: 8px;
            border: 1px solid #e5e5e5;
            border-radius: 4px;
        }
        .item-title {
            font-weight: bold;
        }
        .item-description {
            color: #555;
            margin-top: 2px;
        }
        .item-example {
            background: #f5f5f5;
            padding: 4px 8px;
            border-radius: 3px;
            margin-top: 4px;
            font-size: 11px;
        }
        .answer {
            margin-top: 6px;
        }
        .answer-response {
            font-weight: bold;
            text-transform: capitalize;
        }
        .answer-response.yes { color: #16a34a; }
        .answer-response.partially { color: #d97706; }
        .answer-response.no { color: #dc2626; }
        .answer-note {
            margin-top: 2px;
            color: #555;
            font-style: italic;
        }
    </style>
</head>
<body>
    <h1>{{ $checklist->title }}</h1>
    <div class="meta">
        {{ $checklist->description }}<br>
        Generated for: {{ $user->name }} ({{ $user->email }}) — {{ now()->format('F j, Y') }}
    </div>

    @foreach($checklist->sections as $section)
        <h2>{{ $section->title }}</h2>

        @foreach($section->items as $item)
            @php
                $answer = $answers->get($item->id);
            @endphp
            <div class="item">
                <div class="item-title">{{ $item->title }}</div>
                <div class="item-description">{{ $item->description }}</div>

                @if($item->example)
                    <div class="item-example">Example: {{ $item->example }}</div>
                @endif

                @if($answer)
                    <div class="answer">
                        <span class="answer-response {{ $answer->response }}">{{ $answer->response }}</span>
                        @if($answer->note)
                            <div class="answer-note">Note: {{ $answer->note }}</div>
                        @endif
                    </div>
                @else
                    <div class="answer">
                        <span class="answer-response" style="color: #999;">Not answered</span>
                    </div>
                @endif
            </div>
        @endforeach
    @endforeach
</body>
</html>