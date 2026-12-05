<?php
/**
 * The starter messages, as written by the client.
 *
 * Source: "Prompts for the occasion", supplied 17 November 2026. Thirty-four
 * messages in six groups, plus eight written here for leaving and retirement,
 * which that document does not cover — those are marked in place and are for
 * the client to replace. The client's wording is not edited here beyond two
 * mechanical changes:
 *
 *   (Name)              becomes {first name}, which the plugin fills in from
 *                       the recipient when the card is written.
 *
 *   [your company]      becomes {our company}: the sender's trading name
 *                       from Settings, falling back to the registered name.
 *                       Not {company}, which is the recipient's — swapping
 *                       those two would sign a card with the name of the
 *                       person receiving it.
 *
 *   (round brackets)    become [square brackets]. The document uses both for
 *                       the same job; one convention means the writer can
 *                       spot an unfilled placeholder and say so before a pen
 *                       puts it on a card in ink.
 *
 * Everything in [square brackets] is for the person sending to replace. They
 * are deliberately NOT merge tags: {offer code} and {offer expiry} are filled
 * only by a campaign, and an occasion using them would write a blank onto a
 * card. See CardsCo_Merge::fields().
 *
 * Titles are not in the client's document; they are written here so the
 * writer's chips have something short to show.
 *
 * @package CardsCo
 */

defined( 'ABSPATH' ) || exit;

return array(

	/* ------------------------------------------------- Christmas & seasonal */

	array( 'christmas', 'warm', 'Christmas — thank you for the year',
		'As the year winds down, we want to thank you for being part of our journey. We hope your Christmas is filled with rest, joy and time with the people who matter most. Wishing you a wonderful festive season.' ),

	array( 'christmas', 'warm', 'Christmas — festive offer',
		'The festive season is here, and we have something for you. Enjoy [offer] until [date] as our way of making this season a little more special. Visit [your website] to take advantage of it.' ),

	array( 'new-year', 'sincere', 'New year — the year ahead',
		'A new year brings fresh plans, new goals and more opportunities to grow. Thank you for being part of our journey so far. We look forward to working with you again in the year ahead.' ),

	array( 'christmas', 'warm', 'Seasonal — something special',
		'We’re marking the season with something special. Enjoy [offer] on [product or service] until [date]. If you’ve been thinking about giving it a try, this is a good time to get started.' ),

	array( 'christmas', 'thankful', 'Christmas — after a move',
		'Thank you for choosing us to help with your move this year. We hope you\'re enjoying your new home. Happy Christmas.' ),

	array( 'christmas', 'thankful', 'Christmas — property care',
		'Thank you for letting us look after your property this year. Happy Christmas from everyone at {our company}.' ),

	array( 'christmas', 'warm', 'Christmas — short and open',
		'Happy Christmas from all of us at {our company}. Our door is always open.' ),

	/* ------------------------------------------------------------ Thank you */

	array( 'thank-you', 'thankful', 'Thank you — after a purchase',
		'Thank you for choosing us. We appreciate your business and hope you’re happy with your purchase. We look forward to serving you again.' ),

	array( 'thank-you', 'thankful', 'Thank you — asking for feedback',
		'Thank you for your recent purchase. We hope everything met your expectations. Your feedback would mean a lot to our team, and we’d love to hear what you think.' ),

	array( 'thank-you', 'warm', 'Thank you — new subscriber',
		'Thank you for becoming a customer. We’re glad to have you with us and look forward to helping you get the most out of your subscription.' ),

	array( 'thank-you', 'warm', 'Thank you — come back and see us',
		'Thank you for shopping with us. We hope you’re enjoying your purchase. When you’re ready for something new, we’d love to welcome you back. Explore our latest offerings at [your website].' ),

	array( 'thank-you', 'thankful', 'Thank you — with a discount',
		'We appreciate your recent purchase and would love to welcome you back. Here’s a little something for your next order: use [discount code] to enjoy [offer]. We hope to see you again soon.' ),

	/* -------------------------------------------------------- Special offers */

	array( 'promotion', 'thankful', 'Offer — giving something back',
		'We appreciate your continued support and would love to give something back. Enjoy [discount] on your next order with us. Simply use [discount code] at checkout. We hope to see you again soon!' ),

	array( 'promotion', 'warm', 'Offer — seasonal',
		'We\'re celebrating the season with a special offer just for you. Enjoy [discount or offer] on [product or service] until [date]. Visit our website to take advantage of it.' ),

	array( 'promotion', 'sincere', 'Offer — for valued customers',
		'As our valued customer, we\'d like to give you access to something special. Enjoy [exclusive offer] on [product or service]. Thank you for choosing us!' ),

	array( 'promotion', 'playful', 'Offer — refer a friend',
		'Good things are even better when shared! Refer a friend to {our company} and enjoy [reward or offer] when they complete their first purchase. Visit our website to get your referral code.' ),

	array( 'promotion', 'warm', 'Offer — first purchase',
		'Thinking about trying something new? We\'d love to make your first experience with us a little sweeter. Enjoy [discount or offer] on your first purchase. Use code [discount code] at checkout.' ),

	/* ----------------------------------------------------- Customer milestones */

	array( 'customer-anniversary', 'thankful', 'Milestone — one year',
		'It’s been a year since you joined us, and we wanted to mark the occasion. Thank you for choosing us over the past year. We’re glad to have you as part of our journey.' ),

	array( 'customer-anniversary', 'sincere', 'Milestone — years together',
		'Some relationships are worth taking a moment to appreciate. Thank you for being with us for [number of years]. Your continued trust means a great deal to our team.' ),

	array( 'customer-anniversary', 'warm', 'Milestone — how far you’ve come',
		'We’ve enjoyed being part of your journey, and it’s great to see how far you’ve come. Thank you for letting us play a role in your progress. Here’s to everything you’re building next.' ),

	array( 'customer-anniversary', 'warm', 'Milestone — reached with us',
		'You’ve reached [milestone] with us, and we thought it deserved a little recognition. Thank you for making us part of your routine. We hope to help you reach many more milestones.' ),

	array( 'customer-anniversary', 'formal', 'Milestone — partnership',
		'We’ve reached [milestone] in our partnership, and we’re grateful for the trust and collaboration that brought us here. Thank you for building with us. We look forward to what comes next.' ),

	array( 'customer-anniversary', 'thankful', 'Milestone — continued support',
		'Your continued support hasn’t gone unnoticed. Thank you for choosing us time and again. We’re grateful to have customers like you and look forward to giving you more reasons to stay.' ),

	array( 'customer-anniversary', 'warm', 'Milestone — with a gift',
		'We’re celebrating [milestone] with you and wanted to make it a little more special. Please enjoy [gift or offer] as a small thank-you for being part of our journey.' ),

	array( 'customer-anniversary', 'sincere', 'Milestone — the road ahead',
		'It’s been great working with you so far. As we mark [milestone], we’re excited about the opportunities ahead and look forward to continuing to support your goals.' ),

	/* ------------------------------------------------------------ Birthdays */

	array( 'birthday', 'warm', 'Birthday — the year ahead',
		'Happy birthday! We hope the year ahead brings you good health, exciting opportunities and plenty of reasons to celebrate. Enjoy your special day.' ),

	array( 'birthday', 'warm', 'Birthday — from the company',
		'Happy birthday from all of us at {our company}. We\'re glad to have you as part of our community. We hope you have a lovely celebration and a fantastic year ahead.' ),

	array( 'birthday', 'sincere', 'Birthday — a pleasure working with you',
		'Happy birthday! It\'s been a pleasure working with you, and we hope the year ahead brings you happiness, success and exciting new opportunities. Enjoy your special day!' ),

	array( 'birthday', 'warm', 'Birthday — for the team',
		'Happy birthday, {first name}! Thank you for being an important part of our team. We appreciate all you bring to {our company} and hope you have a fantastic day and a wonderful year ahead.' ),

	array( 'birthday', 'thankful', 'Birthday — grateful to work together',
		'Happy birthday! We\'re grateful for the opportunity to work with you and look forward to more great things together. Wishing you happiness, good health and continued success in the year ahead.' ),

	array( 'birthday', 'playful', 'Birthday — with a treat',
		'It\'s your birthday, and we\'d love to celebrate with you! Enjoy [discount or offer] on your next purchase as a little birthday treat from us. Have a wonderful day!' ),

	/* ------------------------------------------------ Leaving & retirement */

	/*
	 * NOT the client's wording. "Prompts for the occasion" has nothing for
	 * leaving or retirement, and the occasion is on the approved list, so
	 * these eight are written here to the same pattern so the group is not
	 * empty on the site. They are meant to be replaced: the wording for
	 * every other group came from the client and this group should too.
	 */

	array( 'leaving', 'warm', 'Leaving — thank you and good luck',
		'Thank you for everything you have brought to {our company}, {first name}. You will be missed here, and we are grateful for the part you played. Wishing you every success in what comes next.' ),

	array( 'leaving', 'sincere', 'Leaving — the mark you leave',
		'Your work here has made a real difference, and it will not be forgotten. Thank you for [contribution]. We hope the next step brings you everything you are hoping for.' ),

	array( 'leaving', 'thankful', 'Leaving — from the team',
		'From all of us at {our company}, thank you. It has been a pleasure working alongside you, and we are sorry to see you go. Please keep in touch.' ),

	array( 'leaving', 'warm', 'Leaving — after a long stay',
		'[Number] years with us, and you leave with our thanks. Thank you for all you have given {our company}, {first name}. Good luck with the new role.' ),

	array( 'retirement', 'warm', 'Retirement — time to enjoy it',
		'Congratulations on your retirement, {first name}. After [number] years of hard work, it is time to enjoy it. Thank you for everything you have given {our company}.' ),

	array( 'retirement', 'sincere', 'Retirement — a career to be proud of',
		'A career to be proud of, and a retirement well earned. Thank you for the years you gave us, and for everything you taught the people around you. Enjoy every bit of it.' ),

	array( 'retirement', 'thankful', 'Retirement — thank you for the years',
		'Thank you for [number] years at {our company}. You have been part of so much of what we have built here. Wishing you a long, happy and very well-deserved retirement.' ),

	array( 'retirement', 'playful', 'Retirement — no more Monday mornings',
		'No more early starts, no more Monday mornings. Congratulations, {first name}. Enjoy the rest, and do not be a stranger.' ),

	/* --------------------------------------------------- Promotions & offers */

	array( 'promotion', 'warm', 'Promotion — claim the offer',
		'We have something special for you. Enjoy [discount or offer] on [product or service] until [date]. Use code [discount code] at checkout to claim the offer.' ),

	array( 'promotion', 'sincere', 'Promotion — upgrade',
		'Ready to get more out of [product or service]? You can now upgrade to [plan or package] and enjoy [specific benefits]. Take a look at the options here: [link].' ),

	array( 'promotion', 'warm', 'Promotion — limited time',
		'For a limited time, you can enjoy [offer] on [product or service]. The offer ends on [date], so visit [link] if you’d like to take advantage of it.' ),

	array( 'promotion', 'thankful', 'Promotion — thank-you reward',
		'We appreciate your continued support and wanted to give you something in return. Enjoy [reward or offer] on your next purchase as a thank-you for choosing us.' ),

	/*
	 * ---------------------------------------------------------------------
	 * Supplied 5 December 2026 ("MESSAGES"), for the occasions that had
	 * nothing written: forty-one, the client's wording as it stands. The
	 * same two mechanical changes as above: (first name) is {first name}
	 * and (company), which in every one of these is the sender, is
	 * {our company}. [discount or offer] is left in square brackets so the
	 * sender has to put their own words there.
	 * ---------------------------------------------------------------------
	 */

	/* Work anniversary */

	array( 'work-anniversary', 'warm', 'Work anniversary — energy and ideas',
		"Happy work anniversary, {first name}! Thank you for the energy, ideas and hard work you bring every day. We're glad you're on this team." ),

	array( 'work-anniversary', 'warm', 'Work anniversary — from all of us',
		"Happy work anniversary from all of us at {our company}! You're amazing and we're so grateful to have you on our team. It's another year of great work, and we can't wait to see what you do next." ),

	array( 'work-anniversary', 'sincere', 'Work anniversary — more wins together',
		"Happy work anniversary! It's been a pleasure working alongside you this past year. Here's to more wins together." ),

	array( 'work-anniversary', 'thankful', 'Work anniversary — another year',
		"Cheers to another year, {first name}! We appreciate your commitment and everything you've helped us build." ),

	array( 'work-anniversary', 'thankful', 'Work anniversary — showing up',
		"Happy work anniversary! Thank you for showing up, stepping up and making work better for everyone around you." ),

	array( 'work-anniversary', 'thankful', 'Work anniversary — grateful for every bit',
		"Another year of you at {our company}, and we're grateful for every bit of it. Happy work anniversary, {first name}!" ),

	array( 'work-anniversary', 'warm', 'Work anniversary — part of the team',
		"Cheers to another year! We hope you've enjoyed being part of the team as much as we've enjoyed working with you. Happy work anniversary!" ),


	/* Welcome */

	array( 'welcome', 'warm', 'Welcome — to the team',
		"Welcome to the team, {first name}! We're excited to have you with us and can't wait to see the great work you'll do here." ),

	array( 'welcome', 'warm', 'Welcome — here to help',
		"Welcome to {our company}! We're so glad you've joined us. If you need anything as you settle in, we're here to help." ),

	array( 'welcome', 'warm', 'Welcome — just the beginning',
		"Welcome aboard, {first name}! This is just the beginning, and we're happy to be starting this journey with you." ),

	array( 'welcome', 'formal', 'Welcome — a great partnership',
		"Welcome to {our company}! Thank you for choosing to work with us. We look forward to a great partnership." ),

	array( 'welcome', 'sincere', 'Welcome — new customer',
		"Hi {first name}, welcome! We're glad to have you as a customer and we'll do our best to make every experience a good one." ),

	array( 'welcome', 'warm', 'Welcome — from all of us',
		"A warm welcome from all of us at {our company}! We're excited to have you here and look forward to working together." ),

	array( 'welcome', 'warm', 'Welcome — joining offer',
		"Welcome to {our company}! As a thank you for joining us, enjoy [discount or offer] on us." ),


	/* Congratulations */

	array( 'congratulations', 'sincere', 'Congratulations — you worked hard',
		"Congratulations, {first name}! You worked hard for this, and it shows. We're proud to celebrate this moment with you. Well done!" ),

	array( 'congratulations', 'warm', 'Congratulations — from all of us',
		"Congratulations from all of us at {our company}! This is well deserved, and we're so proud of you." ),

	array( 'congratulations', 'playful', 'Congratulations — cheering you on',
		"Huge congratulations! This is something to be proud of, and we're cheering you on all the way." ),

	array( 'congratulations', 'warm', 'Congratulations — new role',
		"Congratulations on your new role, {first name}! We're excited to see all the wonderful work you'll do as you take on this new chapter." ),

	array( 'congratulations', 'warm', 'Congratulations — well done',
		"Well done, {first name}! Your dedication made this happen. Here's to many more wins. Proud of you!" ),

	array( 'congratulations', 'sincere', 'Congratulations — milestone',
		"Congratulations on this milestone! It's been a joy watching you get here, and we can't wait to see where you go next." ),

	array( 'congratulations', 'warm', 'Congratulations — celebration offer',
		"Congratulations! To celebrate with you, enjoy [discount or offer] from all of us at {our company}." ),


	/* Eid al-Fitr */

	array( 'eid-al-fitr', 'warm', 'Eid — joy and peace',
		"Eid Mubarak, {first name}! May this Eid fill your home with joy, peace and good company." ),

	array( 'eid-al-fitr', 'warm', 'Eid — from all of us',
		"Eid Mubarak from all of us at {our company}! We wish you and your loved ones a blessed and happy celebration." ),

	array( 'eid-al-fitr', 'warm', 'Eid — as Ramadan ends',
		"As Ramadan comes to an end, we wish you a joyful Eid full of love, laughter and good food. Eid Mubarak!" ),

	array( 'eid-al-fitr', 'thankful', 'Eid — to the team',
		"Eid Mubarak! Thank you for being part of our team. Enjoy a peaceful, well-deserved celebration with family and friends." ),

	array( 'eid-al-fitr', 'sincere', 'Eid — the days ahead',
		"Wishing you a blessed Eid al-Fitr! May the days ahead bring you peace, good health and many reasons to smile." ),

	array( 'eid-al-fitr', 'thankful', 'Eid — thank you for your trust',
		"Eid Mubarak! Thank you for your continued trust in {our company}. We wish you and your family a beautiful celebration." ),

	array( 'eid-al-fitr', 'warm', 'Eid — celebration offer',
		"Eid Mubarak! Celebrate with us and enjoy [discount or offer] this Eid." ),


	/* Diwali */

	array( 'diwali', 'warm', 'Diwali — festival of lights',
		"Happy Diwali, {first name}! May the festival of lights bring warmth, joy and prosperity to you and your family." ),

	array( 'diwali', 'warm', 'Diwali — from all of us',
		"Happy Diwali from all of us at {our company}! We hope your celebration is bright, joyful and full of love." ),

	array( 'diwali', 'warm', 'Diwali — light and laughter',
		"Wishing you a Diwali filled with light, laughter and sweet moments with the people you love." ),

	array( 'diwali', 'thankful', 'Diwali — to the team',
		"Happy Diwali! Thank you for being a valued part of our team. We wish you a bright and prosperous year ahead." ),

	array( 'diwali', 'sincere', 'Diwali — new opportunities',
		"May this Diwali light the way to new opportunities, good health and happiness. Happy Diwali, {first name}!" ),

	array( 'diwali', 'thankful', 'Diwali — to a partner',
		"Happy Diwali! We're grateful for your partnership and wish you and your loved ones a joyful festival of lights." ),

	array( 'diwali', 'warm', 'Diwali — seasonal offer',
		"Happy Diwali! Light up the season with [discount or offer], our gift to you." ),


	/* New Year */

	array( 'new-year', 'warm', 'New year — good health',
		"Happy New Year, {first name}! May this year bring you good health, fresh opportunities and plenty of reasons to celebrate." ),

	array( 'new-year', 'thankful', 'New year — from all of us',
		"Happy New Year from all of us at {our company}! Thank you for being part of our success story. Let's make this year a great one." ),

	array( 'new-year', 'thankful', 'New year — new wins',
		"New year, new wins! Thank you for all you did last year, {first name}. We're excited for what we'll achieve together." ),

	array( 'new-year', 'thankful', 'New year — to a partner',
		"Happy New Year! We're grateful for your partnership and look forward to doing even greater things with you this year. Wishing you all the best!" ),

	array( 'new-year', 'warm', 'New year — fresh start',
		"Cheers to a fresh start! Wishing you a happy, healthy and successful New Year." ),

	array( 'new-year', 'thankful', 'New year — thank-you offer',
		"Happy New Year! Start the year with [discount or offer], our thank you for sticking with us." ),
);
