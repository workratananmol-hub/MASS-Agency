---
title: "Use the WhatsApp Business App and API on the Same Number | MASS"
description: "Meta now lets you keep the WhatsApp Business app on your phone and connect the same number to the API for a chatbot. How coexistence works, what switches off, and what to check before you connect."
canonical: https://mass.llc/whatsapp-business-app-and-api-same-number
---

WhatsApp AI agents · 6 min read24 December 2026

# WhatsApp Business app and API on the same number: what you keep and what you lose

You no longer have to give up the app on your phone to put a chatbot on your number. There are a few trade-offs, and it is better to know them before you connect.

**In this guide** [How it works](https://mass.llc/whatsapp-business-app-and-api-same-number#how) [What you need](https://mass.llc/whatsapp-business-app-and-api-same-number#need) [What changes in the app](https://mass.llc/whatsapp-business-app-and-api-same-number#lose) [What it costs](https://mass.llc/whatsapp-business-app-and-api-same-number#cost) [Is it right for you?](https://mass.llc/whatsapp-business-app-and-api-same-number#fit) [Connecting safely](https://mass.llc/whatsapp-business-app-and-api-same-number#steps) [FAQ](https://mass.llc/whatsapp-business-app-and-api-same-number#faq)

Yes, you can use the WhatsApp Business app and the WhatsApp API on one number. Meta calls it onboarding Business app users, and most people call it coexistence. Your team keeps typing in the app, a chatbot or AI agent replies through the API, and one-to-one chats stay in sync on both sides. You need app version 2.24.17 or newer, and the connection has to go through a Meta Solution Partner or Tech Provider. You lose broadcast lists in the app, and group chats do not sync. MASS builds the [WhatsApp agent](https://mass.llc/whatsapp-ai-agent) that sits on the API side and works with an approved provider for the connection.

## How it works

Before this, moving a number to the API meant removing it from the app. A shop owner who had answered customers from one phone for years had to give that up to get automation, and many decided not to.

With coexistence the number lives in both places. You connect it from inside the app: you enter your number on the provider's sign-up screen, get a message from Meta's official account in WhatsApp, tap Connect and confirm with a code. You also choose whether to share your chat history. If you share it, one-to-one chats from the last six months can be brought across.

After that, a message typed in the app shows up in the connected system, and a message sent through the API shows up in the app.

## What you need

-   The number active on the **WhatsApp Business app**, not the personal WhatsApp app.
-   App version **2.24.17 or newer**.
-   A **Meta Solution Partner or Tech Provider** to run the sign-up. You cannot switch it on alone from the app settings.
-   Access to the Meta business account that should own the number. Keep that in your name, not your agency's.

## What changes in the app

In the app

After you connect

One-to-one chats

Work as before and sync with the API side

Group chats

Work in the app, but the agent cannot see them

Broadcast lists

Switched off. Old lists become read-only

Voice and video calls

No change in the app, not available to the agent through this link

Catalogue, labels, quick replies

No change in the app

Disappearing, view-once and live location messages

Switched off in one-to-one chats

Linked devices

All unlinked when you connect. You can link supported ones again

Broadcast lists are the one that surprises people. If you send offers that way today, those move to approved marketing templates on the API, sent to people who opted in.

## What it costs

Messages you type in the app stay free. Messages sent through the API follow Meta's API pricing, which since 1 October 2026 includes ordinary replies after the first 1,000 a month. Our guide to [WhatsApp API charges](https://mass.llc/whatsapp-business-api-charges-india) explains what counts.

## Is it right for you?

**It fits** if customers already know your number, you want automation for after-hours or repeat questions, and your team is happy in the app.

**A separate API number may be better** if you send high volumes, because a number shared with the app is limited to 20 messages a second, or if several people need a proper shared inbox with assignments. It is also the safer choice if losing broadcast lists would hurt.

## Connecting safely

1.  Back up the chats on the phone and update the app.
2.  Export or note your broadcast lists, and check who on them has actually opted in.
3.  Agree a rule for who answers. The simplest is: when a person types in a chat, the agent stays quiet in that chat until it is handed back.
4.  Connect at a quiet hour. Chat history has to be synced within 24 hours of connecting, so do not start it and leave.
5.  Link WhatsApp Web and other devices again.
6.  Test with your own phone first, then switch the agent on for one type of question before all of them.
7.  Keep opening the app on the main phone. Meta lists about 14 days without activity on it as a reason a number gets disconnected.

The third step matters most. Without it, the customer gets one answer from your staff and another from the agent.

## Frequently asked questions

Will I lose my old WhatsApp chats?

They stay in the app on your phone. You can also choose to share history when you connect, and one-to-one chats from the last six months can then be synced to the connected system.

Can I do this without a provider?

Not by yourself from the app. Meta requires the connection to go through a Solution Partner or a Tech Provider, using its sign-up screen.

Can the chatbot read or reply in my WhatsApp groups?

No. Group chats stay in the app and are not synced to the API.

Will the chatbot reply while my staff are typing?

Only if it is built badly. The agent should pause in a chat as soon as a person replies, and start again only when the chat is handed back or closed.

Why does Meta say my number is already registered?

Usually because the number is being added as a new API number instead of through the option for existing Business app users, or because it is still attached to an earlier provider. Ask your provider which of the two it is before you delete anything in the app.

Does this work with a personal WhatsApp number?

The number has to be on the WhatsApp Business app first. Moving from the personal app to the Business app is free and is done on the phone.

Work with MASS: [WhatsApp AI agents](https://mass.llc/whatsapp-ai-agent), [AI voice agents](https://mass.llc/ai-voice-agent) and [n8n automation](https://mass.llc/n8n-automation) for businesses in [India](https://mass.llc/india), the [UAE](https://mass.llc/uae) and the [UK](https://mass.llc/uk). [Send MASS a brief](https://mass.llc/contact).

**Source:** [Meta, onboard WhatsApp Business app users](https://developers.facebook.com/documentation/business-messaging/whatsapp/embedded-signup/onboarding-business-app-users/), checked 24 December 2026. **Related MASS guides:** [WhatsApp Business API charges in India](https://mass.llc/whatsapp-business-api-charges-india); [WhatsApp chatbot setup for a Bengaluru business](https://mass.llc/whatsapp-chatbot-bengaluru).

## Keep the app your team knows, and add an agent behind it.

[Plan a WhatsApp agent ↗](https://mass.llc/contact)

---

Site directory: https://mass.llc/llms.txt
