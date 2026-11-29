                        @if(!$userId)
                            <a href="{{ route('gang.sites.login',['slug'=>$website->slug,'next'=>request()->getRequestUri()],false) }}">{{ $tr('Log in','تسجيل الدخول') }}</a>
                            <a href="{{ route('gang.sites.register',$website->slug,false) }}">{{ $tr('Register','إنشاء حساب') }}</a>
                        @endif
                        <a href="{{ route('gang.sites.bookings',$website->slug,false) }}">{{ __('My bookings') }}</a>
                        @if(in_array('subscriptions',$features,true))
                            <a href="{{ route('gang.sites.my-subscriptions',$website->slug,false) }}">{{ $tr('My subscriptions','اشتراكاتي') }}</a>
                        @endif
                        @if(in_array('favorites',$features,true))
                            <a href="{{ route('gang.sites.favorites',$website->slug,false) }}">{{ $tr('Favorites','المفضلة') }}</a>
                        @endif
                        @if($userId)
                            <form method="POST" action="{{ route('gang.sites.logout',$website->slug,false) }}">
                                @csrf
                                <button type="submit">{{ $tr('Log out','تسجيل الخروج') }}</button>
                            </form>
                        @endif
