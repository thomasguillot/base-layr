# Make the zip

Build `base-layr.zip` from the source code.

You need Node, `rsync` and `zip`.

## Steps

1. Copy the repository and open a terminal in its folder.
2. Run:

   ```sh
   npm install
   npm run release:archive
   ```

3. Take `release/base-layr.zip`. The command lists the files in it.

The zip leaves out what `.distignore` lists. Then [install it](../getting-started/install.md).
