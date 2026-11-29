            <a href="{{ $homeUrl }}">{{ $tr('Home','الرئيسية') }}</a>
            <a href="{{ $courtsUrl }}">{{ $tr('Courts','الملاعب') }}</a>
            @if(in_array('group_games',$features,true))
                <a href="{{ $public ? route('gang.sites.games',$website->slug,false) : route('admin.site-studio.preview',['screen'=>'games'],false) }}">{{ $tr('Group games','المباريات') }}</a>
            @endif
            @if(in_array('subscriptions',$features,true))
                <a href="{{ $public ? route('gang.sites.subscriptions',$website->slug,false) : route('admin.site-studio.preview',['screen'=>'subscriptions'],false) }}">{{ $tr('Subscriptions','الاشتراكات') }}</a>
            @endif
            @if(in_array('contact',$features,true))
                <a href="{{ $homeUrl }}#contact">{{ $tr('Contact us','تواصل معنا') }}</a>
            @endif
            @if(in_array('chatbot',$features,true))
                @if($public)
                    <a href="{{ route('gang.sites.chatbot',$website->slug,false) }}">{{ $tr('AI assistant','المساعد الذكي') }}</a>
                @else
                    <a href="#" aria-disabled="true" tabindex="-1" style="pointer-events:none">{{ $tr('AI assistant','المساعد الذكي') }}</a>
                @endif
            @endif
