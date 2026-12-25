---
title: "WhatsApp Business API Charges in India: What Changed in October 2026 | MASS"
description: "Since 1 October 2026 Meta charges for ordinary WhatsApp API replies, not only templates. What an Indian business pays for now, what is still free, and how to keep a chatbot from sending more than it needs to."
canonical: https://mass.llc/whatsapp-business-api-charges-india
---

WhatsApp AI agents · 6 min read24 December 2026

# WhatsApp Business API charges in India: what changed in October 2026

Replies to customers used to be free on the WhatsApp API. They are not any more, after the first 1,000 a month. Here is what that means if you run, or plan to run, a chatbot.

**In this guide** [What changed](https://mass.llc/whatsapp-business-api-charges-india#changed) [What is charged now](https://mass.llc/whatsapp-business-api-charges-india#charged) [What is still free](https://mass.llc/whatsapp-business-api-charges-india#free) [Work out your volume](https://mass.llc/whatsapp-business-api-charges-india#estimate) [Keep the bill down](https://mass.llc/whatsapp-business-api-charges-india#design) [API or free app](https://mass.llc/whatsapp-business-api-charges-india#app) [FAQ](https://mass.llc/whatsapp-business-api-charges-india#faq)

Since 1 October 2026, Meta charges for service messages on the WhatsApp Business Platform (the API). Those are the ordinary replies you or your chatbot send within 24 hours of a customer writing to you. Each business phone number gets 1,000 of them free every month, and Meta charges from the 1,001st. Utility templates sent as replies, such as an order update, are also charged again. Messages from customers to you are not charged, and the free WhatsApp Business app is not affected. MASS builds [WhatsApp AI agents](https://mass.llc/whatsapp-ai-agent). Meta sets and publishes these rates, not MASS.

## What changed on 1 October 2026

From November 2024 until the end of September 2026, replies inside the 24-hour customer service window cost nothing on the API. Many businesses, and many chatbots, were planned around that. Meta ended it on 1 October 2026 and started charging per delivered message again.

Two kinds of message moved from free to paid:

-   **Service messages.** Any non-template reply: a text, an image, a location request. It makes no difference whether a person or an AI agent wrote it.
-   **Utility templates sent as a reply.** For example, a booking confirmation sent while the customer is still chatting with you.

If you are reading an older guide that says "replies within 24 hours are free", it was written before this change.

## What Meta charges for now

Message

Example

Charged?

Customer writes to you

"Is Saturday available?"

No

Service message (your reply)

"Yes, 11 am or 4 pm. Which suits you?"

Yes, after 1,000 a month per number

Utility template

Appointment reminder, order update

Yes

Authentication template

One-time password

Yes

Marketing template

Festival offer to opted-in customers

Yes

The rate depends on the type of message and the country code of the customer's number, so a business in India writing to a customer in Dubai pays the UAE rate. Meta has a rupee rate card, and it can change rates at the start of any quarter. We link to [Meta's pricing page](https://developers.facebook.com/docs/whatsapp/pricing) rather than copy the figures here, because a copied rate goes out of date.

## What is still free

-   **The first 1,000 service messages a month**, for each business phone number. Unused ones do not carry over.
-   **Chats that start from a click-to-WhatsApp ad.** If the customer taps your ad on their phone and you reply within 24 hours, Meta opens a free window that can last up to 7 days.
-   **Everything customers send you.**
-   **The WhatsApp Business app itself.** Messages you type in the app are still free.

One thing to check today: Meta needs a payment method on the account. Without one, it stops delivering replies once the free 1,000 are used.

## Work out your own volume first

You need one number: how many messages your side sends in a month, not how many chats you have. Pick ten recent WhatsApp conversations, count the messages your business sent in each, take the average, and multiply by the chats you get in a month.

For example, 200 chats a month with 5 replies each is 1,000 service messages, which is the free allowance exactly. The same 200 chats with 12 short replies each is 2,400, so 1,400 are charged. The number of customers did not change. The way the bot talks did.

## How to keep a chatbot from running up the bill

1.  **Say it in one message.** Bots that send a greeting, then a line, then a question are now paying three times for one answer.
2.  **Ask for details together.** "Your name, the service and the day you prefer" is one message. Three questions are three.
3.  **Use buttons and lists for common choices.** They cut the back and forth.
4.  **Drop replies that add nothing.** The customer's "ok thanks" does not need an answer.
5.  **Hand over early when a person is needed.** Ten bot messages that end in a transfer help nobody.
6.  **Look at the count every month.** Meta marks each delivered message as free or charged, so it can be logged to a sheet with [n8n](https://mass.llc/n8n-automation).

Shorter conversations are usually better for the customer too.

## Is the free app enough for you?

If you get a handful of messages a day and answer them yourself, stay on the WhatsApp Business app. The API is worth paying for when enquiries are missed after hours, when several people answer from one number, or when replies need your calendar, CRM or order system. You can also [run the app and the API on the same number](https://mass.llc/whatsapp-business-app-and-api-same-number), so your team types free replies in the app and the automation handles the rest.

## Frequently asked questions

Is the WhatsApp Business API free in India?

No. Each business phone number gets 1,000 free service messages a month. After that, replies are charged per delivered message, and template messages are charged from the first one. The WhatsApp Business app is still free.

Do I pay when a customer messages me?

No. Meta only charges for messages a business sends to a customer.

Does an AI chatbot cost more in Meta charges than a person replying?

The rate per message is the same if your own agent runs on the API. A bot can cost more in total if it sends many short messages, so the conversation should be designed to need fewer.

Are replies free if the customer came from my ad?

They can be. When a customer taps a click-to-WhatsApp ad on a phone and you reply within 24 hours, Meta does not charge for your messages in that window, which can stay open for up to 7 days.

Does a provider add its own fee?

Many do, as a monthly plan, a mark-up on each message, or both. Ask for Meta's charge and the provider's charge as two separate lines.

What does MASS charge for a WhatsApp agent?

It depends on the systems to connect, the languages and the number of conversations, so MASS scopes it before quoting. Meta's charges are separate from the build.

Work with MASS: [WhatsApp AI agents](https://mass.llc/whatsapp-ai-agent), [AI voice agents](https://mass.llc/ai-voice-agent) and [n8n automation](https://mass.llc/n8n-automation) for businesses in [Bengaluru, Hyderabad, Vijayawada and across India](https://mass.llc/india). [Send MASS a brief](https://mass.llc/contact).

**Source:** [Meta, pricing on the WhatsApp Business Platform](https://developers.facebook.com/docs/whatsapp/pricing), checked 24 December 2026. **Related MASS guides:** [WhatsApp chatbot setup for a Bengaluru business](https://mass.llc/whatsapp-chatbot-bengaluru); [WhatsApp chatbot for a UAE business](https://mass.llc/whatsapp-chatbot-uae).

## Get an agent that answers in one message, not five.

[Plan a WhatsApp agent ↗](https://mass.llc/contact)

---

Site directory: https://mass.llc/llms.txt
