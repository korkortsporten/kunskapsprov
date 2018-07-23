@component('mail::message')
# Tack för ditt köp!

@if($order['account'])
Ditt konto har nu skapas och din {{ $order['days'] }}-dagarsperiod har aktiverats. Dina inloggningsuppgifter är:

**Email: ** {{ $order['account']->email }}

**Lösenord: ** {{ $order['account']->passwordClear }}

Här loggar du in [{{ route('login') }}]({{ route('login') }}).

Du kan ändra ditt lösenord under fliken **konto -> säkerhet** eller använda länken [här]({{ route('account.security') }}).

@else
Din akriverinskod har nu skapats. Med aktiveringskoden kan du aktivera ett konto genom att gå in på [{{ route('activate') }}]({{ route('activate') }}). När aktiveringskoden löses in kommer din {{ $order['days'] }}-dagarsperiod börja.

**Aktiveringskod: ** {{ $order['code']->code }}

@endif

@endcomponent
