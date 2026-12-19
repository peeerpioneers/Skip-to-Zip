# Skip-to-Zip


> One tiny snippet. User types a ZIP / postal code → city, state, and country fill themselves.

Most web forms still make people type city + state + country by hand.  
All 1 really needs is st.address and zip. use this **Skip-to-Zip** then your form filler, client  
can fill st.address and zip and the form will complete the rest.   
Add this to your form dev and your clients will be so happy with this efficiency hack.  

Drop a few lines into your form and the location fields auto-complete.  
No account. No API key. Free forever (powered by the excellent [zippopotam.us](https://www.zippopotam.us)).

**Repo:** https://github.com/peeerpioneers/Skip-to-Zip

---

## Why this exists

Developers are busy. Address forms are boring.  
Most of us ship the form without the autofill and call it a day.  
This repo is the 30-second fix so you never have to think about it again.

## Top languages covered

| Language       | Why it matters                                      | Example folder   |
|----------------|-----------------------------------------------------|------------------|
| **JavaScript** | Runs in the browser on ~99% of websites             | `examples/js/`   |
| **PHP**        | Still powers ~70%+ of all websites with a server    | `examples/php/`  |

## Quick start (JavaScript – recommended)

```html
<!-- Just include the script and point it at your inputs -->
<script src="https://cdn.jsdelivr.net/gh/peeerpioneers/Skip-to-Zip@main/examples/js/skip-zip.js"></script>
<script>
  SkipZip.init({
    zip:         '#zip',
    city:        '#city',
    state:       '#state',
    country:     '#country',   // optional
    countryCode: 'us'          // default – change for other countries
  });
</script>
```

That’s it. User types a 5-digit ZIP → city + state appear.

### Options

| Option         | Type               | Default | Description                                      |
|----------------|--------------------|---------|--------------------------------------------------|
| `zip`          | selector / Element | —       | Required. The postal-code input                  |
| `city`         | selector / Element | —       | City field to fill                               |
| `state`        | selector / Element | —       | State / province field                           |
| `country`      | selector / Element | —       | Optional country field                           |
| `countryCode`  | string             | `'us'`  | ISO 3166-1 alpha-2 (us, ca, de, fr, gb, …)      |
| `debounceMs`   | number             | `350`   | Wait time after typing before lookup             |
| `onSuccess`    | function           | —       | Called with full API response                    |
| `onError`      | function           | —       | Called on failure                                |
| `onLoading`    | function           | —       | Called with `true`/`false` while fetching        |

## Live demo

Open `examples/js/index.html` in any browser (or host it).

## How it works

1. User finishes typing a postal code  
2. We hit `https://api.zippopotam.us/{country}/{postal}`  
3. Response contains place name, state, country, lat/long  
4. We fill the matching form fields  

No backend required for the JS version.  
The PHP version is useful when you want to keep the API call on the server (rate-limit protection, logging, etc.).

## Supported countries

Anything zippopotam.us supports (60+ countries):  
US, CA, DE, FR, GB, NL, AU, BR, IN, JP, MX, …  
Just change the `countryCode`.

## Credits

- **Idea & packaging**: Peer Pioneers  
- **Implementation & polish**: [Grok](https://x.ai) (xAI)  
- **Data**: [GeoNames](https://www.geonames.org) via [zippopotam.us](https://www.zippopotam.us)

Feel free to star, fork, improve, or just copy-paste into your next form.  
Let’s make fewer people type “Beverly Hills, CA” by hand in 2026.

--- this code was written with Grok.Ai kind assistance. 

MIT License – do whatever you want with it.
