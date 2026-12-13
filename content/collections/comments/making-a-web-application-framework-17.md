---
id: making-a-web-application-framework-17
blueprint: comment
title: 'Making a Web Application Framework - 17'
task: 'entry::making-a-web-application-framework'
publication_date: '2026-12-13T11:58:00+01:00'
---

Hey hey!

Today, I've got a very juicy update with a couple of announcements :D.

First of all, [in case you missed my socials](https://noeldemartin.social/@noeldemartin/117155018608208861), I did start migrating Media Kraken to Aerogel, and I finally have a version that you can use: [I just released the beta](https://github.com/NoelDeMartin/media-kraken/issues/58). It's still a beta, but the stable release shouldn't be too far off... along with a stable release for Aerogel? We will see. I'll talk more about this shortly, but before that...

The other thing I have to announce is that I've started working on [a Solid project with the government of Luxembourg](https://govtechlab.public.lu/en/call-solution/2026/gov-pod-provider.html) 🥳. You may wonder why I'm including this announcement in a task about Aerogel... well, the app is going to be a local-first PWA built with Vue. As you can imagine, there is a lot of overlap with the work I'm doing here. That means my libraries will get a lot more robust :). I've also launched [my second attempt at standardizing CRDTs in Solid](https://github.com/solid/specification/issues/833). And I'm not working on this project alone. I partnered with [MarsBased](https://marsbased.com), a consultancy whose work I've been following for a while and I'm very happy to be collaborating with.

Something you will notice if you visit my website is a new [work with me](/work-with-me) page. I won't talk too much about it here (because we're dangerously veering off-topic). But as you may know if you've been reading my blog, I've been [trying to work on Solid fulltime](https://noeldemartin.com/blog/the-end-of-the-chapter#here-we-go-again) for 2+ years, [without much success](https://noeldemartin.com/blog/the-soul-crushing-reality-of-job-seeking#the-nlnet-fiasco). But after landing 2 projects (the one I just announced and [my work on SolidOS](https://solidos.solidcommunity.net/public/2026/NLnet%20Grant%20Milestone%203m%20and%203p.html)), I thought that maybe I could give this consulting thing a try. We'll see how that goes.

Now, coming back to Media Kraken and Aerogel. I've been working on a lot of things since my last update!

First, I've continued improving the tooling that I mentioned a while ago: from Cypress to Playwright, from ESLint and Prettier to Oxlint and Oxfmt (using [vite+](https://viteplus.dev/)), etc. I'm very happy with the current state of the code and dependencies, and there are very few things regarding tooling that I'd like to improve before being done with this task (maybe the CLI is one of them, but honestly it's more of a nice-to-have).

Something else I've changed in terms of dependencies is the authentication library. I had been using Inrupt's library for a long time, but even back in 2021 [I wasn't completely happy with it](https://forum.solidproject.org/t/authenticating-offline-first-solid-apps/4208). I couldn't find any alternatives that convinced me to switch... until [Christoph Braun's (uvdsl) library](https://github.com/uvdsl/solid-oidc-client-browser) came out. I haven't used it too much in production yet, but [SolidOS also switched to it](https://github.com/SolidOS/solid-ui/pull/760), so I'm pretty confident it is alright. In any case, I still left the option to log in with Inrupt's library in case somebody struggles with this. If you're not familiar with my qualms with Inrupt's library, TLDR it refuses to store anything in the browser's storage, which means every time you opened my apps you'd need to "reconnect" with the authentication provider... But of course, that's not how most apps out there work, and it resulted in an awful UX (especially for a local-first app). With Christoph's library, you don't need to reauthenticate every time the app is opened, allowing a true local-first experience.

Other than those, I have implemented A TON of new features 😄: Shows, Discovery, Lists, a Stats page, Metadata Synchronization, Table views, etc. I even added Dark Mode! Now, I will confess, it's not the best Dark Mode I have seen... and yes, I have relied a lot on AI for that part... but it should be good enough, and I expect to improve it as I start using the app myself (and get feedback from others).

Finally, I want to talk about how I implemented Discovery and sharing in the app. I already implemented sharing in [Umai](https://umai.noeldemartin.com), and the previous version of Media Kraken had a secret "viewer". But the way I've done it now is even better.

First of all, I got rid of the idea of a viewer entirely. It always bothered me that in Umai, in order to share a recipe, you had to use a special sharing url to the viewer. Now, you can simply copy & paste the url straight from the browser (though the sharing modal still exists, of course). If you want to learn more about how this works, I discussed it a while ago in the Solid Forum: [Should Solid Apps have pretty urls?](https://forum.solidproject.org/t/should-solid-apps-have-pretty-urls/6308). There is still a "viewer" UI, but it's just a `&sharing=true` query param on the same url.

Something else to mention is how I am declaring lists. Essentially, the only thing that can be shared in Media Kraken is Lists of media, which I modeled as `schema:ItemList`. However, I also did the same for the list of public recipes in Umai... so, how would an app be able to distinguish between the two, without reading their contents? I struggled with this for a while, but eventually I ended up using `schema:about`. This is what I'm writing to the public type index:

```turtle
<#favorites>
    a solid:TypeRegistration ;
    solid:forClass schema:ItemList ;
    solid:instance </lists/favorites#it> .

</lists/favorites#it> schema:about schema:Movie, schema:TVSeries .
```

Of course, this is something that other apps aren't likely to understand, because it's not the typical use of Type Indexes... But as Tim mentioned in [Bag Of Chips](https://www.w3.org/DesignIssues/BagOfChips.html), that shouldn't be a problem.

The last thing that wasn't straightforward to model was "following" people. In this new version of Media Kraken, you can follow others for recommendations (and it works even if you don't have a Solid account, in true local-first fashion). But I wasn't able to find a previous convention to do that... or rather, the one I found wasn't right. In SolidOS, `foaf:knows` is used to "add friends". My initial instinct was to use just that. However, as I looked more into it, I found some issues. In particular, it would be very unexpected that you start following someone's movie recommendations in Media Kraken, and all of a sudden they are listed as "friends" in your public SolidOS profile. At the same time, I still wanted to take advantage of the existing connections... After [talking it over with the SolidOS team](https://matrix.to/#/!wAfwwonbRnRLYejFOR:gitter.im/$ZQhZbaiPb3OQ1t-jkC4O5iXsGaUMThVGgmffo2c8jZ8), I decided to go with something in between. The follows in Media Kraken are now modeled with `schema:FollowAction` (also using `schema:about`, to distinguish between other potential types of follow), but your friends appear as suggestions to get you started.

And with that, we're done with today's update! As I said, it was a juicy one :). Now, [go try Media Kraken](https://media-kraken.noeldemartin.com) and let me know what you think!
