"""Trusted-CA or private-CA HTTPS status example; no redirects."""
import json
import os
import ssl
import urllib.request
from urllib.parse import urlsplit

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None

url = os.environ["SMSGW_URL"].rstrip("/")
parts = urlsplit(url)
if parts.scheme != "https" or not parts.hostname or parts.username or parts.password or parts.query or parts.fragment:
    raise SystemExit("Configure an HTTPS gateway origin")
context = ssl.create_default_context(cafile=os.getenv("SMSGW_CA") or None)
opener = urllib.request.build_opener(NoRedirect(), urllib.request.HTTPSHandler(context=context))
request = urllib.request.Request(url + "/api/v1/status", headers={"X-API-Key": os.environ["SMSGW_TOKEN"]})
with opener.open(request, timeout=20) as response:
    print(json.dumps(json.load(response), indent=2))
