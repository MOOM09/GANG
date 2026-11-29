<?php

namespace App\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/** A declarative appearance schema. No raw CSS, HTML, URLs or scripts from AI. */
class WebsiteAppearance
{
    public const SCREENS = ['home','courts','court','custom','games','subscriptions','bookings','favorites','transaction'];
    public const COLORS = ['background','surface','primary','text'];
    public const CHOICES = [
        'font'=>['system','modern','serif'],
        'hero'=>['split','center','image_first'],
        'cards'=>['grid','list','compact'],
        'navigation'=>['centered','stacked','split'],
        'navbar_style'=>['solid','transparent','glass'],
        'navbar_position'=>['sticky','static'],
        'footer'=>['columns','compact'],
        'spacing'=>['compact','normal','spacious'],
        'corners'=>['square','soft','round'],
        'home_order'=>['hero_first','courts_first'],
    ];

    public static function rules(string $prefix = 'appearance'): array
    {
        $keys = array_merge(self::COLORS,array_keys(self::CHOICES));
        $rules = [$prefix=>['sometimes','nullable','array:'.implode(',',array_merge($keys,['screens']))],
            "$prefix.screens"=>['sometimes','array:'.implode(',',self::SCREENS)],
            "$prefix.screens.*"=>['array:'.implode(',',$keys)]];
        foreach ([$prefix,"$prefix.screens.*"] as $path) {
            foreach (self::COLORS as $key) $rules["$path.$key"]=['sometimes','string','regex:/^#[0-9a-fA-F]{6}$/D'];
            foreach (self::CHOICES as $key=>$choices) $rules["$path.$key"]=['sometimes',Rule::in($choices)];
        }
        return $rules;
    }

    private static function clean(array $data): array
    {
        $result=[];
        foreach (self::COLORS as $key) if (is_string($data[$key]??null) && preg_match('/^#[0-9a-fA-F]{6}$/D',$data[$key])) $result[$key]=$data[$key];
        foreach (self::CHOICES as $key=>$choices) if (in_array($data[$key]??null,$choices,true)) $result[$key]=$data[$key];
        return $result;
    }

    public static function merge(?array $previous, ?array $changes): ?array
    {
        if ($changes === null) return null;
        $validated=Validator::make(['appearance'=>$changes],self::rules())->validate()['appearance'];
        $result=array_replace(self::clean($previous??[]),self::clean($validated));
        foreach (self::SCREENS as $screen) {
            $style=array_replace(self::clean($previous['screens'][$screen]??[]), self::clean($validated['screens'][$screen]??[]));
            if ($style) $result['screens'][$screen]=$style;
        }
        return $result;
    }

    public static function resolve(?array $design, string $screen): array
    {
        return array_replace(self::clean($design??[]), self::clean($design['screens'][$screen]??[]));
    }

    private static function luminance(string $color): float
    {
        $rgb=array_map(static function ($pair) {
            $v=hexdec($pair)/255;
            return $v<=0.04045 ? $v/12.92 : (($v+0.055)/1.055)**2.4;
        },str_split(substr($color,1),2));
        return $rgb[0]*0.2126+$rgb[1]*0.7152+$rgb[2]*0.0722;
    }

    private static function contrast(string $a, string $b): float
    {
        $x=self::luminance($a); $y=self::luminance($b);
        return (max($x,$y)+0.05)/(min($x,$y)+0.05);
    }

    private static function foreground(string $background): string
    {
        return self::contrast($background,'#FFFFFF') >= self::contrast($background,'#000000') ? '#FFFFFF' : '#000000';
    }

    public static function variables(array $style, string $theme = 'forest'): string
    {
        $style=self::clean($style);
        $vars=[];
        if (array_intersect(self::COLORS,array_keys($style))) {
            $defaults=[
                'forest'=>['#F1FAF5','#193128','#176B4D'], 'sand'=>['#FDF7EE','#372D22','#98601E'],
                'ocean'=>['#F2F6FD','#182C49','#193F79'], 'orange'=>['#FFF5ED','#332A25','#C8520D'],
                'midnight'=>['#F4F5F7','#232C39','#344255'],
            ][$theme]??['#F1FAF5','#193128','#176B4D'];
            $bg=$style['background']??'#FFFFFF';
            $ink=$style['text']??(isset($style['background']) ? self::foreground($bg) : $defaults[1]);
            if (self::contrast($bg,$ink)<4.5) $ink=self::foreground($bg);
            $surface=$style['surface']??(isset($style['background']) ? $bg : $defaults[0]);
            if (self::contrast($surface,$ink)<4.5) $surface=$bg;
            $accent=$style['primary']??$defaults[2];
            $vars=['bg'=>$bg,'layer'=>$surface,'ink'=>$ink,'muted'=>$ink,'accent'=>$accent,
                'accent-ink'=>self::foreground($accent),'accent-text'=>self::contrast($bg,$accent)>=4.5 && self::contrast($surface,$accent)>=4.5 ? $accent : $ink,'tint'=>$surface,'glow'=>$accent,
                'line'=>'color-mix(in srgb, '.$ink.' 20%, '.$bg.')'];
        }
        if (isset($style['font'])) $vars['site-font']=['system'=>'Tahoma,Arial,sans-serif','modern'=>'system-ui,sans-serif','serif'=>'Georgia,serif'][$style['font']];
        if (isset($style['corners'])) $vars['site-radius']=['square'=>'0px','soft'=>'12px','round'=>'28px'][$style['corners']];
        if (isset($style['spacing'])) $vars['site-space']=['compact'=>'36px','normal'=>'70px','spacious'=>'104px'][$style['spacing']];
        return implode(';',array_map(fn ($key,$value)=>'--'.$key.':'.$value,array_keys($vars),array_values($vars)));
    }

    public static function classes(array $style): string
    {
        $style=self::clean($style);
        $classes=['site-custom'];
        foreach (['hero','cards','navigation','navbar_style','navbar_position','footer','home_order','spacing','corners'] as $key) if (isset($style[$key])) $classes[]='site-'.$key.'-'.$style[$key];
        if (array_intersect(self::COLORS,array_keys($style))) $classes[]='site-custom-palette';
        return implode(' ',$classes);
    }
}
