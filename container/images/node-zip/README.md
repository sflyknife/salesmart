# Node.js Zip Image

This image provides a Node.js environment with zip utilities, designed for building and packaging Node.js applications.

## Usage

Build the Docker image:

```sh
docker build -t node-zip .
```

Run a container:

```sh
docker run --rm -it node-zip
```

## Features

- Based on official Node.js image
- Includes `zip` and `unzip` utilities

## Example

To build and zip your Node.js project:

```sh
docker run --rm -v $(pwd):/app node-zip bash -c "npm install && zip -r app.zip ."
```
