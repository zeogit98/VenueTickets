# SSL, HTTPS, and Optional Certificate Login

This file supports the SSL/certificate lecture discussion. Normal username/password login works without SSL client certificates.

## 1. HTTPS With XAMPP/Apache

1. Enable Apache SSL module in XAMPP.
2. Open Apache config and enable:

```apache
LoadModule ssl_module modules/mod_ssl.so
Include conf/extra/httpd-ssl.conf
```

3. Create or configure a local HTTPS virtual host that points to the Laravel `public` folder:

```apache
<VirtualHost _default_:443>
    ServerName venuetickets.local
    DocumentRoot "C:/path/to/VenueTickets_Final/public"

    SSLEngine on
    SSLCertificateFile "C:/xampp/apache/conf/ssl.crt/server.crt"
    SSLCertificateKeyFile "C:/xampp/apache/conf/ssl.key/server.key"

    <Directory "C:/path/to/VenueTickets_Final/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

4. Set:

```env
APP_URL=https://venuetickets.local
APP_DEBUG=false
```

## 2. Create A Local CA And Website Certificate

Example OpenSSL commands:

```bash
openssl genrsa -out localCA.key 4096
openssl req -x509 -new -nodes -key localCA.key -sha256 -days 3650 -out localCA.crt

openssl genrsa -out server.key 2048
openssl req -new -key server.key -out server.csr
openssl x509 -req -in server.csr -CA localCA.crt -CAkey localCA.key -CAcreateserial -out server.crt -days 825 -sha256
```

Install/trust `localCA.crt` on the local machine for testing.

## 3. User Certificate

Create a user certificate that includes the user's email address:

```bash
openssl genrsa -out user.key 2048
openssl req -new -key user.key -out user.csr -subj "/CN=VenueTickets User/emailAddress=buyer@venuetickets.com"
openssl x509 -req -in user.csr -CA localCA.crt -CAkey localCA.key -CAcreateserial -out user.crt -days 365 -sha256
openssl pkcs12 -export -out user.p12 -inkey user.key -in user.crt -certfile localCA.crt
```

Import `user.p12` into the browser certificate store.

## 4. Optional Client Certificate Verification In Apache

Add this to the HTTPS virtual host only when testing certificate login:

```apache
SSLCACertificateFile "C:/xampp/apache/conf/ssl.crt/localCA.crt"
SSLVerifyClient optional
SSLVerifyDepth 2
SSLOptions +StdEnvVars +ExportCertData
```

Apache exposes the client certificate to PHP in `$_SERVER['SSL_CLIENT_CERT']`.

## 5. Certificate Login In This Project

The route is:

```text
/certificate-login
```

The controller:

1. Reads `$_SERVER['SSL_CLIENT_CERT']`.
2. Parses it with `openssl_x509_parse`.
3. Extracts `subject.emailAddress`.
4. Finds a local user with the same email.
5. Logs that user in.

If no certificate is provided, or no matching user exists, normal login still works.

## 6. Discussion Notes

- SSL/TLS encrypts traffic and protects credentials/session cookies in transit.
- A website certificate proves server identity to the browser.
- A user/client certificate can prove user identity to the server.
- Certificate login is optional because normal Laravel authentication must still work for users without certificates.
- In production, never use self-signed certificates; use a trusted CA and keep private keys protected.
