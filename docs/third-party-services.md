# APES CIC third-party and connected services

| Service | Destination | Purpose | Placement | Tab behaviour | Personal data risk | Migration handling |
| --- | --- | --- | --- | --- | --- | --- |
| APES Shelter & Rescue | `https://www.apesshelter.org.uk/` | Linked service website | Main nav and content | New tab preferred | External service manages its own flows | Kept external |
| APES Pet Care Clinic | `https://www.apespetcare.org.uk/` | Linked service website | Main nav and content | New tab preferred | External service manages its own flows | Kept external |
| APES Shop | `https://www.apesshop.co.uk/` | Online shop | Pet Shop content | New tab preferred | External checkout and customer data | Kept external |
| APES donor route | `https://www.apesdonor.social/` | Donation journey | Donate page and footer-linked journey | Same tab acceptable, new tab also acceptable | Yes | Kept external |
| Contact centre | `https://contact.apes.org.uk/` | Former general-enquiry bridge | Retired from visitor routes except retained `/24-7-services/` content | Same tab acceptable | Yes | Visitor links now go to `/contact/` |
| Help centre | `https://help.apes.org.uk/` | Support content | Contact page and footer | Same tab acceptable | Possible | Kept external |
| Shelter Manager | `https://service.sheltermanager.com/` | Lost and found pet reporting | Service content | Same tab acceptable | Yes | Kept external |
| PetManager | `https://petmanager.app/` | Boarding bookings | Boarding page | Same tab acceptable | Yes | Kept external |
| Zoho public forms | `https://forms.zohopublic.eu/` | Enterprise mailing-list sign-up | Enterprise mailing list page | Same tab acceptable | Yes | Kept external |
| APES CareBase | `https://carebase.apes.org.uk/` | Welfare data platform | Legacy news bridge | New tab preferred | Possible | Kept external |
| APES Newsroom | `https://www.apesnews.org.uk/` | Central public news destination | Nav, bridge pages and update CTAs | Same tab acceptable | Low | Kept external |
| APES Social | `https://social.apes.org.uk/` | Community or social route | Homepage and footer context | New tab preferred | Possible | Kept external |
| MyAPES | `https://www.myapes.me.uk/` | Portal or member-facing area | Legacy connected-service context | New tab preferred | Yes | Kept external |
| MyAPES contact form | `https://myaccount.myapes.me.uk/embed/forms/loader.js` | Embedded public enquiry form | `/contact/` | Same tab | Yes | MyAPES is the processor for contact form submissions |
| MyAPES ticket | `https://myaccount.myapes.me.uk/open-a-ticket` | Account ticket route | Contact page | New tab preferred | Yes | Kept external |
| Chatwoot | `https://chatwoot.workspace.apes.org.uk` | Live chat | Shared footer loader | Same tab | Yes | Kept external |
| Network status | `https://ourstatus.apes.org.uk/` | Operational status route | Connected-service context | New tab preferred | Low | Kept external |
| Discord | `https://discord.gg/` | Community support | 24/7 services and homepage context | New tab preferred | Yes | Kept external |
| YouTube | `https://www.youtube.com/` | Live stream or public media | Homepage context | New tab preferred | Low | Kept external |
| WhatsApp | `https://whatsapp.com/` | Messaging route where publicly linked | Connected-service context | New tab preferred | Yes | Kept external |
| WorkDrive | `https://workdrive.zoho.eu/` | Document-sharing route where publicly linked | Connected-service context | New tab preferred | Possible | Kept external |
| Raklet | `https://apescic.raklet.com/` | Membership or community tooling where publicly linked | Connected-service context | New tab preferred | Yes | Kept external |

## Notes

- The rebuild intentionally keeps transactional, support and community tooling outside the Cloudron LAMP site unless APES later requests a local replacement.
- External services that may process personal data are documented here so the rebuilt site does not introduce an unreviewed local data-capture backend.
- The MyAPES contact form on `/contact/` loads `https://myaccount.myapes.me.uk/embed/forms/loader.js` and frames the MyAPES ticket form. If a Content-Security-Policy is added later, allow `https://myaccount.myapes.me.uk` in `script-src`, `frame-src` and `connect-src`, and keep Chatwoot working.
- Existing `X-Content-Type-Options: nosniff` and `Referrer-Policy: strict-origin-when-cross-origin` stay in `public/.htaccess`. No full CSP is added in this change.
