<!DOCTYPE html>
<html lang='en'>
<HEAD>
    <TITLE>CPFA0A9 - Object not found</TITLE>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <style>
        a {
            color: #7790F0
        }

        a:visited,
        a:link {
            text-decoration: underline;
        }

        .blue {
            color: #7790F0;
        }

        .green {
            color: lime;
        }

        .white {
            color: white;
        }

        .bgblack {
            background-color: black;
        }

        table {
            margin-left: auto;
            margin-right: auto;
            border: 5px solid grey;
            border-collapse: collapse;

        }
    </style>
    <script src='https://code.jquery.com/jquery-4.1.0.min.js'></script>
    <script>
        $(function () {
            const filename = window.location.pathname.split('/').pop();
            $('.requestedPath').text(filename);

            // populate locale correct date & time
            const now = new Date();
            const userLanguage = navigator.language;
            const date = now.toLocaleDateString(userLanguage, {
                year: '2-digit',
                month: '2-digit',
                day: '2-digit'
            });

            const time = now.toLocaleTimeString(userLanguage, {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            });

            $('#displayDate').text(date);
            $('#displayTime').text(time);

            const searchUrl = 'https://archive.midrange.com/search-all';

            function handleExit() {
                if (history.length > 1) {
                    history.back();
                } else {
                    console.log('No history');
                    window.location.href = searchUrl;
                }
            }

            function invalidKey() {
                const messageElement = $('#message');
                if (messageElement.text() !== '') {
                    console.log('Message already displayed');
                    return;
                }

                messageElement.text('Function key not allowed.');
                console.log('Message displayed');
                setTimeout(() => {
                    // clear message after 5 seconds
                    messageElement.text('');
                    console.log('Message cleared');
                }, 5000);
            }

            const actions = {
                Enter: () => window.location.href = searchUrl,
                F3: handleExit,
                F6: () => window.print(),
                F12: handleExit
            };

            // Handle keyboard shortcuts
            $(document).on('keydown', event => {
                if (event.ctrlKey || event.altKey || event.metaKey || event.shiftKey) {
                    return;
                }

                const action = actions[event.key];

                if (typeof action === 'function') {
                    event.preventDefault();

                    if (!event.originalEvent.repeat) {
                        console.log('Executing action:', event.key);
                        action();
                    }
                } else {
                    invalidKey();
                }
            });

            // Handle mouse clicks
            $('#f3, #print, #f12').on('click', event => {
                event.preventDefault();

                const keys = {
                    f3: 'F3',
                    print: 'F6',
                    f12: 'F12'
                };

                actions[keys[this.id]]();
            });
        })
    </script>

</HEAD>
<BODY style="font-family: monospace; font-size: 12pt">
<noscript>This page requires JavsScript for the full experience</noscript>
<br/>
<table>
    <tr>
        <td class="bgblack">
<pre><span class="white">                         Additional Message Information</span>
<span class="green"">
 Message ID . . . . . . :   CPFA0A9       Severity . . . . . . . :   40
 Message type . . . . . :   Escape
 Date sent  . . . . . . :   <span id="displayDate"></span>      Time sent  . . . . . . :   <span id="displayTime"></span>

 Message . . . . :   Object not found.  Object is <span class='requestedPath'></span>.
 Cause . . . . . :   Object <span class='requestedPath'></span>, or a directory in the object path,
   could not be found, or its type cannot be resolved by this function.
 Recovery  . . . :   Correct the name or specify an object of the correct type.
   To determine if the object exists, use the  Work with Object Links (WRKLNK)
   command. If the name exists, check the type of the object. If the name
   contains symbolic link objects, ensure the path names they resolve to exist.
    Retry the operation.






<span class="white">                                                                         Bottom </span>

 <a class='blue' href="https://archive.midrange.com/search-all">Press Enter to continue.</a>

 <span class='blue'><a id="f3" href="#">F3=Exit</a>   <a id="print" href="#">F6=Print</a>  F9=Display message details
 F10=Display messages in job log   <a id="f12" href='#'>F12=Cancel</a>   F21=Select assistance level</span>
 <span class="white" id="message"></span>
</pre>
        </td>
    </tr>
</table>
</body>
</html>
