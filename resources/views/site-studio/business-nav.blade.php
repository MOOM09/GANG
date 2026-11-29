@php($businessLinks=['offers'=>['Offers','العروض'],'tournaments'=>['Tournaments','البطولات'],'chatbot'=>['AI assistant','المساعد الذكي'],'notifications'=>['Notifications','الإشعارات']])
@foreach($businessLinks as $key=>$labels)
    @if(in_array($key,$siteFeatures,true))
        <a href="{{ route('gang.sites.'.$key,$website->slug) }}">{{ app()->isLocale('ar') ? $labels[1] : $labels[0] }}</a>
    @endif
@endforeach
