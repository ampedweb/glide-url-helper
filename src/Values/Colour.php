<?php

declare(strict_types=1);

namespace AmpedWeb\GlideUrl\Values;

use AmpedWeb\GlideUrl\Exceptions\InvalidColourException;

/**
 * A colour in one of the formats Glide reads: a colour name, three or six hex digits (RGB), one decimal digit and
 * three hex digits, or two decimal digits and six hex digits. The leading decimal digits are the alpha, read by
 * Glide as tenths or hundredths of full opacity, which is why a hex digit there is rejected.
 *
 * A name is stored in lower case and hex digits in upper case.
 */
final class Colour
{
    /**
     * The colour names Glide recognises, the same set as its own lookup table.
     */
    public const array NAMES = [
        'aliceblue',
        'antiquewhite',
        'aqua',
        'aquamarine',
        'azure',
        'beige',
        'bisque',
        'black',
        'blanchedalmond',
        'blue',
        'blueviolet',
        'brown',
        'burlywood',
        'cadetblue',
        'chartreuse',
        'chocolate',
        'coral',
        'cornflowerblue',
        'cornsilk',
        'crimson',
        'cyan',
        'darkblue',
        'darkcyan',
        'darkgoldenrod',
        'darkgray',
        'darkgreen',
        'darkkhaki',
        'darkmagenta',
        'darkolivegreen',
        'darkorange',
        'darkorchid',
        'darkred',
        'darksalmon',
        'darkseagreen',
        'darkslateblue',
        'darkslategray',
        'darkturquoise',
        'darkviolet',
        'deeppink',
        'deepskyblue',
        'dimgray',
        'dodgerblue',
        'firebrick',
        'floralwhite',
        'forestgreen',
        'fuchsia',
        'gainsboro',
        'ghostwhite',
        'gold',
        'goldenrod',
        'gray',
        'green',
        'greenyellow',
        'honeydew',
        'hotpink',
        'indianred',
        'indigo',
        'ivory',
        'khaki',
        'lavender',
        'lavenderblush',
        'lawngreen',
        'lemonchiffon',
        'lightblue',
        'lightcoral',
        'lightcyan',
        'lightgoldenrodyellow',
        'lightgray',
        'lightgreen',
        'lightpink',
        'lightsalmon',
        'lightseagreen',
        'lightskyblue',
        'lightslategray',
        'lightsteelblue',
        'lightyellow',
        'lime',
        'limegreen',
        'linen',
        'magenta',
        'maroon',
        'mediumaquamarine',
        'mediumblue',
        'mediumorchid',
        'mediumpurple',
        'mediumseagreen',
        'mediumslateblue',
        'mediumspringgreen',
        'mediumturquoise',
        'mediumvioletred',
        'midnightblue',
        'mintcream',
        'mistyrose',
        'moccasin',
        'navajowhite',
        'navy',
        'oldlace',
        'olive',
        'olivedrab',
        'orange',
        'orangered',
        'orchid',
        'palegoldenrod',
        'palegreen',
        'paleturquoise',
        'palevioletred',
        'papayawhip',
        'peachpuff',
        'peru',
        'pink',
        'plum',
        'powderblue',
        'purple',
        'rebeccapurple',
        'red',
        'rosybrown',
        'royalblue',
        'saddlebrown',
        'salmon',
        'sandybrown',
        'seagreen',
        'seashell',
        'sienna',
        'silver',
        'skyblue',
        'slateblue',
        'slategray',
        'snow',
        'springgreen',
        'steelblue',
        'tan',
        'teal',
        'thistle',
        'tomato',
        'turquoise',
        'violet',
        'wheat',
        'white',
        'whitesmoke',
        'yellow',
        'yellowgreen',
    ];

    /**
     * Glide's four hex patterns in one, anchored with \z so that a trailing newline does not match.
     */
    private const string HEX_PATTERN = '/^(?:[0-9a-f]{3}|[0-9][0-9a-f]{3}|[0-9a-f]{6}|[0-9]{2}[0-9a-f]{6})\z/i';

    /**
     * @param string $value The colour as Glide receives it.
     */
    private function __construct(public readonly string $value)
    {
    }

    /**
     * @throws InvalidColourException If the colour is in none of the accepted formats.
     */
    public static function parse(string $colour): self
    {
        $name = strtolower($colour);

        if (in_array($name, self::NAMES, true)) {
            return new self($name);
        }

        if (preg_match(self::HEX_PATTERN, $colour) === 1) {
            return new self(strtoupper($colour));
        }

        throw new InvalidColourException(sprintf(
            '"%s" is not a Glide colour: expected a colour name, three or six hex digits, one decimal digit and '
            . 'three hex digits, or two decimal digits and six hex digits.',
            $colour,
        ));
    }
}
