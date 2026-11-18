#!/bin/bash

# This upgrade a dockhand hawser agent running as a docker container.

IMAGE="ghcr.io/finsys/hawser"
STACKS_DIR="/home/david/hawser-stacks"

# Make sure the docker command exists
if ! command -v docker >/dev/null 2>&1;then
  echo "docker command not found"
  exit 100
fi

# Make sure an .env file exists
if [ ! -e .env ];then
  echo ".env file not found"
  exit 100
fi

# Load contents of .env into current shell
source .env

# Stop and remove the hawser container if it exists
CONTAINER=$(docker ps --quiet --filter "name=hawser")

# If it does, stop and remove it
if [ -n "$CONTAINER" ];then
  docker stop "$CONTAINER"
  docker wait "$CONTAINER"
  docker rm "$CONTAINER"
fi

# Remove the hawser image if it exists
ID=$(docker images --quiet $IMAGE)

if [ -n "$ID" ];then
  docker rmi "$ID"
fi

# Pull & run the latest hawser image
docker run --detach \
  --name hawser \
  --restart unless-stopped \
  -volume /var/run/docker.sock:/var/run/docker.sock \
  -volume "$STACKS_DIR":/opt/hawser-stacks \
  -env STACKS_DIR=/opt/hawser-stacks \
  -env TOKEN="$HAWSER_TOKEN" \
  -port 2376:2376 \
  "$IMAGE:latest"
