INSERT INTO ng_configs (module,name,value) VALUES
	 ('oauth','clientId','YOUR_GOOGLE_CLIENT_ID'),
	 ('oauth','clientSecret','YOUR_GOOGLE_CLIENT_SECRET'),
	 ('oauth','redirectUri','window.location.origin');
	 ('oauth','scopes','openid profile email https://mail.google.com https://www.googleapis.com/auth/gmail.readonly'),
	 ('oauth','responseType','code'),
	 ('oauth','accessType','offline'),
	 ('oauth','authUrl','https://accounts.google.com/o/oauth2/v2/auth
'),
	 ('oauth','tokenUrl','https://oauth2.googleapis.com/token
'),
	 ('oauth','grantType','authorization_code');
