<?php
/**
 * Shared definition of the 12 detection signals (server-side mirror of the
 * SIGNALS array in assets/js/analyzer.js). Used to render the Signals page
 * without depending on JavaScript.
 */
function tl_signals(): array
{
    return [
        ['ico' => '🎣', 'title' => 'Clickbait phrasing',     'desc' => 'Curiosity-gap hooks engineered to make you click before you think.'],
        ['ico' => '🔊', 'title' => 'Shouting in CAPS',       'desc' => 'Excessive capital letters used to fake urgency and intensity.'],
        ['ico' => '❗', 'title' => 'Punctuation spam',       'desc' => 'Strings of !!! and ??? that manufacture emotional pressure.'],
        ['ico' => '😱', 'title' => 'Fear & threat language', 'desc' => 'Words designed to trigger alarm and shut down calm reasoning.'],
        ['ico' => '⏳', 'title' => 'False urgency',          'desc' => '“Act now / share before it’s deleted” pressure to bypass scrutiny.'],
        ['ico' => '💯', 'title' => 'Absolute claims',        'desc' => '“Always / never / 100% / miracle cure” — real reporting rarely is.'],
        ['ico' => '🕳️', 'title' => 'Conspiracy framing',     'desc' => '“They’re hiding the truth” narratives that resist verification.'],
        ['ico' => '👻', 'title' => 'Vague sourcing',         'desc' => '“Experts say / studies show” with no nameable, checkable source.'],
        ['ico' => '🎭', 'title' => 'Emotional loading',      'desc' => 'Loaded adjectives (“bombshell”, “disgusting”) that bypass logic.'],
        ['ico' => '⚔️', 'title' => 'Divisive us-vs-them',    'desc' => 'Tribal framing that turns an issue into an enemy to be defeated.'],
        ['ico' => '✅', 'title' => 'Credibility markers',    'desc' => 'Named sources, institutions and data that can be independently checked.'],
        ['ico' => '🏷️', 'title' => 'Source reputation',      'desc' => 'When you paste a URL, the domain is checked against known sources.'],
    ];
}
