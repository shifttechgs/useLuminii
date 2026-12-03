<?php

namespace App\Support;

/**
 * The industries the marketing site speaks to. One entry per page at /industries/{slug};
 * the navbar, footer and sitemap read the same list.
 *
 * Copy rules: every "fit" line maps to something the product does today (enquiries with a
 * source, quotes from the services list accepted online, jobs on the calendar with a team
 * member, invoices paid online, recurring invoices, expenses with the slip, reports,
 * WhatsApp). "note" says plainly what useLuminii is not, where a visitor might assume it is.
 */
class Industries
{
    public static function all(): array
    {
        return [
            'home-services' => [
                'meta'   => 'Software for plumbers, electricians and handymen: every call-out, quote and follow-up on one record, from the first WhatsApp to the paid invoice.',
                'name'   => 'Home services & trades',
                'icon'   => 'ph-wrench',
                'short'  => 'Plumbers, electricians, builders, handymen',
                'line1'  => 'Spend the day on the tools,',
                'accent' => 'not on the admin',
                'sub'    => 'Plumbers, electricians, painters and handymen run on call-outs, quotes and follow-up work. useLuminii keeps each one on a record, from the first WhatsApp to the paid invoice.',
                'leaks'  => [
                    ['On site', 'A call-out comes in on WhatsApp while you\'re under a sink. By the time you look, they\'ve called someone else.'],
                    ['After hours', 'You promised three quotes tonight. You\'re pricing them from memory at the kitchen table.'],
                    ['Next week', 'The client said yes. Nobody wrote down the address, the date or who\'s going.'],
                    ['Month end', 'Two finished jobs were never invoiced. Nobody noticed.'],
                ],
                'fits'   => [
                    ['Every call-out on one list', 'Website form, WhatsApp or a phone call: each enquiry lands with the next thing to do.'],
                    ['Quotes from your own prices', 'Pick your call-out fee, labour and parts from your services list. The client accepts online.'],
                    ['Jobs on the calendar', 'An accepted quote becomes a job with a date, an address and a team member.'],
                    ['Paid from the invoice', 'Invoice from the job in a click. Clients pay by card online.'],
                ],
                'note'   => null,
            ],
            'solar-installers' => [
                'name'   => 'Solar installers',
                'icon'   => 'ph-solar-panel',
                'short'  => 'Residential and commercial installs',
                'line1'  => 'Long sales cycles,',
                'accent' => 'no lost leads',
                'sub'    => 'Solar sales take weeks: a site visit, a detailed quote, a decision, then a staged install. useLuminii keeps every lead moving and every stage paid.',
                'leaks'  => [
                    ['Week 1', 'A homeowner asks about a 5kW system. The enquiry sits in an inbox while you\'re on an install.'],
                    ['Week 2', 'The site visit happens, but the quote takes days to build in a spreadsheet.'],
                    ['Week 4', 'They\'re still deciding. Nobody follows up, and a competitor does.'],
                    ['Install', 'The deposit is paid. The balance invoice is forgotten after handover.'],
                ],
                'fits'   => [
                    ['Every lead, with a next step', 'See which enquiries need a site visit, a quote or a follow-up, oldest first.'],
                    ['Detailed quotes, fast', 'Panels, inverters, batteries and labour from your services list, totalled for you.'],
                    ['Installs on the calendar', 'Book the install team against a date once the quote is accepted.'],
                    ['Deposit and balance', 'Invoice each stage from the job, paid online by card.'],
                ],
                'note'   => null,
            ],
            'salons-spas' => [
                'meta'   => 'Software for salons and spas: Instagram and WhatsApp enquiries on one list, client history in one place, and what the month earned.',
                'name'   => 'Salons & spas',
                'icon'   => 'ph-scissors',
                'short'  => 'Hair, beauty, nails and spa',
                'line1'  => 'Keep your chair full',
                'accent' => 'and your books straight',
                'sub'    => 'Salons and spas take enquiries all day on Instagram and WhatsApp. useLuminii gives every one a reply, keeps the client history in one place and shows what the month earned.',
                'leaks'  => [
                    ['10:00', 'A bridal party asks for a group quote on Instagram. It\'s lost under the day\'s DMs.'],
                    ['13:30', 'A regular wants her usual colour. Nobody remembers which one.'],
                    ['17:00', 'A package price is promised on WhatsApp, then forgotten.'],
                    ['Month end', 'Product costs and slips are in a shoebox. Was it a good month?'],
                ],
                'fits'   => [
                    ['Every enquiry answered', 'Messages from your site and WhatsApp land on one list with a next step.'],
                    ['Client history on file', 'Notes and past work on each client, so anyone on the team can pick up.'],
                    ['Package and group quotes', 'Build them from your treatment list and send a link to accept.'],
                    ['Know your numbers', 'Expenses logged with the slip, and reports on what came in.'],
                ],
                'note'   => 'useLuminii doesn\'t take online bookings yet. Appointments go on the team calendar.',
            ],
            'estate-agents' => [
                'meta'   => 'Software for estate agents: enquiries from portals, boards and referrals on one list, with who needs a reply today and every lead tracked.',
                'name'   => 'Estate agents',
                'icon'   => 'ph-house-line',
                'short'  => 'Sales and rentals',
                'line1'  => 'Every buyer and seller,',
                'accent' => 'followed up',
                'sub'    => 'Agents get enquiries from portals, boards, referrals and calls. useLuminii captures every one, shows who needs a reply today, and tracks each person from first contact to signed.',
                'leaks'  => [
                    ['Saturday', 'Twelve show-day enquiries on scraps of paper. Monday, half are forgotten.'],
                    ['Portal lead', 'A buyer asks about a listing at 21:00. By morning they\'ve viewed with another agent.'],
                    ['Valuation', 'A seller asked for a valuation two weeks ago. Nobody called back.'],
                    ['Referral', 'A past client sends a friend. The friend never hears from you.'],
                ],
                'fits'   => [
                    ['One list for every source', 'Portal, website, referral or walk-in, each lead is tagged with where it came from.'],
                    ['A next step on each', 'Overdue follow-ups rise to the top, so nobody goes cold.'],
                    ['A pipeline you can see', 'Drag each lead along your pipeline, from new to converted.'],
                    ['Your whole team in sync', 'Assign each lead to an agent, so everyone knows whose it is.'],
                ],
                'note'   => 'useLuminii isn\'t a listings or property portal. It manages the people behind the enquiries.',
            ],
            'fitness-studios' => [
                'name'   => 'Fitness & studios',
                'icon'   => 'ph-barbell',
                'short'  => 'Gyms, trainers, yoga and pilates',
                'line1'  => 'More members,',
                'accent' => 'less chasing',
                'sub'    => 'Studios and trainers live on trial enquiries and monthly fees. useLuminii follows up every trial and bills members automatically each month.',
                'leaks'  => [
                    ['Monday', 'Five people ask about a trial class. Two get a reply.'],
                    ['Trial day', 'They loved the session. Nobody follows up with a membership offer.'],
                    ['The 1st', 'Monthly fees go out by hand, one EFT reminder at a time.'],
                    ['The 15th', 'Who still hasn\'t paid? Someone checks the bank statement line by line.'],
                ],
                'fits'   => [
                    ['Every trial followed up', 'Enquiries land with a next step, oldest first, until they join or say no.'],
                    ['Membership offers', 'Send packages and PT bundles as quotes they accept online.'],
                    ['Monthly fees on repeat', 'Recurring invoices go out on schedule, payable by card.'],
                    ['See who\'s overdue', 'Overdue invoices show up in your notifications, not your bank statement.'],
                ],
                'note'   => 'useLuminii doesn\'t do class booking or door access. It handles enquiries, members and billing.',
            ],
            'dentists-clinics' => [
                'meta'   => 'Software for dental practices and clinics: new-patient enquiries and treatment quotes on one list, with a next step on each.',
                'name'   => 'Dentists & clinics',
                'icon'   => 'ph-tooth',
                'short'  => 'Dental, physio and private practices',
                'line1'  => 'New patient enquiries,',
                'accent' => 'never missed',
                'sub'    => 'Practices lose new patients when enquiries and treatment quotes slip between the front desk and the inbox. useLuminii keeps both on one list, with a next step on each.',
                'leaks'  => [
                    ['Morning', 'A new patient asks about implants by email. The front desk is too busy to reply.'],
                    ['Consult', 'A treatment plan is discussed, but the written quote takes a week.'],
                    ['Two weeks', 'The patient is weighing it up. Nobody checks in.'],
                    ['Month end', 'Private accounts are still waiting for statements.'],
                ],
                'fits'   => [
                    ['Every enquiry answered', 'Web, phone and email enquiries on one list with a next step.'],
                    ['Treatment quotes', 'Build them from your fee list and send a link the patient accepts.'],
                    ['Follow-ups that happen', 'Quotes awaiting a decision stay visible until someone acts.'],
                    ['Private billing', 'Invoice private work and take card payment online.'],
                ],
                'note'   => 'useLuminii isn\'t a clinical records or medical aid billing system. Keep clinical notes in your practice software.',
            ],
            'med-spas' => [
                'meta'   => 'Software for aesthetic clinics: every enquiry on one list, treatment packages clients accept online, and a follow-up for the undecided.',
                'name'   => 'Med spas',
                'icon'   => 'ph-sparkle',
                'short'  => 'Aesthetics and skin clinics',
                'line1'  => 'Turn consultations',
                'accent' => 'into treatment plans',
                'sub'    => 'Aesthetic clinics win clients with fast replies and clear treatment pricing. useLuminii answers every enquiry, sends packages to accept online and follows up the undecided.',
                'leaks'  => [
                    ['Instagram', 'A client asks about a course of treatments. The DM is never answered.'],
                    ['Consultation', 'A package price is quoted out loud, then never sent in writing.'],
                    ['Next week', 'They\'re thinking it over. Nobody follows up.'],
                    ['Course', 'Session three of six. Has the client paid for the course?'],
                ],
                'fits'   => [
                    ['Every enquiry with a reply', 'Messages land on one list, with the next thing to do.'],
                    ['Treatment packages', 'Quote courses and packages from your treatment list, accepted online.'],
                    ['Follow up the undecided', 'Quotes waiting on a decision stay in view until someone acts.'],
                    ['Paid online', 'Invoice and take card payment for packages or single sessions.'],
                ],
                'note'   => 'useLuminii isn\'t a clinical records system. Keep consent forms and clinical notes in your practice software.',
            ],
            'chiropractors' => [
                'name'   => 'Chiropractors',
                'icon'   => 'ph-heartbeat',
                'short'  => 'Chiro and wellness practices',
                'line1'  => 'Fill your diary',
                'accent' => 'from every enquiry',
                'sub'    => 'New patients find you online and ask questions before they book. useLuminii makes sure each one gets an answer, and that care plans are quoted and paid.',
                'leaks'  => [
                    ['Evening', 'Someone with back pain fills in your website form. They hear nothing for two days.'],
                    ['First visit', 'A care plan is recommended. The price is on a sticky note.'],
                    ['Week 3', 'The patient stops coming. Nobody notices.'],
                    ['Month end', 'Self-paying patients\' accounts are still open.'],
                ],
                'fits'   => [
                    ['Every new patient enquiry', 'Website and WhatsApp enquiries on one list, with a next step.'],
                    ['Care plans as quotes', 'Send plans built from your fee list, accepted online.'],
                    ['Client history', 'Notes and past work on each patient record, visible to your team.'],
                    ['Self-pay made easy', 'Invoice and take card payment online.'],
                ],
                'note'   => 'useLuminii isn\'t a clinical records system. Keep clinical notes in your practice software.',
            ],
            'auto-dealers' => [
                'meta'   => 'Software for car dealers: enquiries from every listing on one list, so you reply first and keep each buyer moving to a sale.',
                'name'   => 'Auto dealers',
                'icon'   => 'ph-car',
                'short'  => 'Dealerships and used car lots',
                'line1'  => 'Every car enquiry,',
                'accent' => 'followed up fast',
                'sub'    => 'Buyers enquire on several listings at once. The dealer who replies first usually wins. useLuminii puts every enquiry on one list and keeps each buyer moving to a sale.',
                'leaks'  => [
                    ['Listing site', 'A buyer asks about a bakkie on Sunday night. Your team sees it on Tuesday.'],
                    ['Test drive', 'They loved it but want to think. Nobody calls back.'],
                    ['Trade-in', 'An offer is promised by WhatsApp and never sent.'],
                    ['Month end', 'Which salesperson closed what? Nobody can say for sure.'],
                ],
                'fits'   => [
                    ['Every listing enquiry', 'Leads from your site, listing portals and walk-ins, tagged with their source.'],
                    ['Speed to reply', 'New and overdue enquiries rise to the top of the list.'],
                    ['Offers in writing', 'Send offers and add-ons as quotes the buyer accepts online.'],
                    ['A pipeline per salesperson', 'Assign each lead to a salesperson and watch it move to converted.'],
                ],
                'note'   => 'useLuminii isn\'t a stock or vehicle inventory system. It manages buyers and enquiries.',
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        return static::all()[$slug] ?? null;
    }
}
