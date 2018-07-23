@component('mail::message')
# Kunde inte genomföra köp på grund av ogiltiga stripe-nycklar

En kund försökte precis genomföra ett köp på körkortsporten men gick inte att genomföra köpet på grund av ogiltiga stripe-nycklar.

Gå in i din dashboard på stripe.com och gå till **Developers -> API keys**. Där hittar du 2 nycklar, Publishable key och Secret key. Kopiera nycklarna och placera dom i körkortsportens adminpanel under **settings** och sedan respektive nyckel-fält.

Det här mailet har skickats automatiskt av servern.

@endcomponent
